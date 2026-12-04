<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const ROLE_COMPANY_ADMIN = 2;
    private const STATUS_ACTIVE = 1;
    private const STATUS_PENDING = 4;

    public function register_submit(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:150',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email|unique:companies,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted',
        ]);

        try {
            $userId = DB::transaction(function () use ($request) {
                $companyId = DB::table('companies')->insertGetId([
                    'company_name' => $request->company_name,
                    'company_code' => 'HRO-' . Str::upper(Str::random(10)),
                    'status_id' => self::STATUS_PENDING,
                    'email_verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return DB::table('users')->insertGetId([
                    'company_id' => $companyId,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => encryptPassword($request->password),
                    'role_id' => self::ROLE_COMPANY_ADMIN,
                    'status_id' => self::STATUS_PENDING,
                    'email_verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

            $user = DB::table('users')->where('id', $userId)->first();

            if (!$this->sendVerificationEmail($user)) {
                return redirect()->route('login')->with('warning', 'Your account was created, but the verification email could not be sent. Please request another email.');
            }

            return redirect()->route('login')->with('success', 'Registration successful. Please check your email to verify your account before logging in.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput($request->except('password', 'password_confirmation'))->with('error', 'Registration failed. Please try again.');
        }
    }

    private function sendVerificationEmail(object $user): bool
    {
        try {
            $plainToken = Str::random(64);

            DB::table('email_verification_tokens')->where('user_id', $user->id)->delete();

            DB::table('email_verification_tokens')->insert([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addMinutes(30),
                'created_at' => now(),
            ]);

            $verificationUrl = route('verify_email', ['token' => $plainToken]);
            $viewData = [
                'name' => $user->name,
                'email' => $user->email,
                'verificationUrl' => $verificationUrl,
                'verification_url' => $verificationUrl,
            ];

            $message = view('mail_template.email_verify', $viewData)->render();

            return send_mail($user->email, [], 'Verify Your Hrorbit Email', $message, null, null, 'Hrorbit Email Verification');
        } catch (\Throwable $e) {
            Log::error('Hrorbit verification email failed: ' . $e->getMessage());
            return false;
        }
    }

    public function verify_email(string $token)
    {
        $verification = DB::table('email_verification_tokens')->where('token_hash', hash('sha256', $token))->first();

        if (!$verification) {
            return redirect()->route('login')->with('error', 'This verification link is invalid or has already been used.');
        }

        if (now()->greaterThan($verification->expires_at)) {
            DB::table('email_verification_tokens')->where('id', $verification->id)->delete();
            return redirect()->route('login')->with('error', 'This verification link has expired. Please request a new one.');
        }

        $user = DB::table('users')->where('id', $verification->user_id)->first();

        if (!$user) {
            DB::table('email_verification_tokens')->where('id', $verification->id)->delete();
            return redirect()->route('login')->with('error', 'The account associated with this link could not be found.');
        }

        DB::transaction(function () use ($user, $verification) {
            DB::table('users')->where('id', $user->id)->update([
                'email_verified_at' => now(),
                'status_id' => self::STATUS_ACTIVE,
                'updated_at' => now(),
            ]);

            if ($user->company_id) {
                DB::table('companies')->where('id', $user->company_id)->update([
                    'email_verified_at' => now(),
                    'status_id' => self::STATUS_ACTIVE,
                    'updated_at' => now(),
                ]);
            }

            DB::table('email_verification_tokens')->where('id', $verification->id)->delete();
        });

        return redirect()->route('login')->with('success', 'Email verified successfully. You can now log in.');
    }

    public function resend_verification(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $user = DB::table('users')->where('email', $request->email)->first();

        if ($user && !$user->email_verified_at) {
            $this->sendVerificationEmail($user);
        }

        return redirect()->route('login')->with('success', 'If your account exists and needs verification, a verification email will be sent.');
    }

    public function admin_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user || !verifyPassword($request->password, $user->password)) {
            return back()->withInput($request->only('email'))->with('error', 'Invalid email or password.');
        }

        if (!$user->email_verified_at) {
            return back()->withInput($request->only('email'))->with('show_verification_form', true)->with('error', 'Please verify your email before logging in.');
        }

        if ((int) $user->status_id !== self::STATUS_ACTIVE) {
            return back()->withInput($request->only('email'))->with('error', 'Your account is inactive. Please contact support.');
        }

        if (!in_array((int) $user->role_id, [1, 2, 3, 4], true)) {
            return back()->withInput($request->only('email'))->with('error', 'Your account does not have a valid role. Please contact support.');
        }

        if ($user->company_id !== null) {
            $company = DB::table('companies')->where('id', $user->company_id)->first();

            if (!$company || (int) $company->status_id !== self::STATUS_ACTIVE || !$company->email_verified_at) {
                return back()->withInput($request->only('email'))->with('error', 'Your company account is inactive or not verified.');
            }
        }

        $employee = DB::table('employees as e')
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->leftJoin('designations as des', 'des.id', '=', 'e.designation_id')
            ->where('e.user_id', $user->id)
            ->where('e.company_id', $user->company_id)
            ->where('e.status_id', '!=', 3)
            ->select('e.profile_image', 'd.department_name', 'des.designation_name')
            ->first();

            // prints($employee);

        // Get permissions assigned to this role
        // $permissions = DB::table('role_permissions as rp')
        //     ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
        //     ->where('rp.role_id', (int) $user->role_id)
        //     ->pluck('p.permission_name')
        //     ->toArray();


        $permissions = DB::table('role_permissions as rp')
                ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
                ->where('rp.role_id', $user->role_id)
                ->where(function ($query) use ($user) {
                    if ($user->company_id === null) {
                        $query->where('rp.company_id', 0)
                            ->where('p.module_name', 'platform');
                    } else {
                        $query->whereIn('rp.company_id', [0, (int) $user->company_id])
                            ->where('p.module_name', '!=', 'platform');
                    }
                })
                ->distinct()
                ->pluck('p.permission_name')
                ->toArray();

        // prints($employee);
        $sessionUser = (object) [
            'id' => $user->id,
            'company_id' => $user->company_id,
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'status_id' => $user->status_id,
            'profile_image' => !empty($employee->profile_image) ? asset($employee->profile_image ? : 'backend_assets/img/profiles/user.jpg') : asset('backend_assets/img/profiles/user.jpg'),
            'department' => $employee->department_name ?? null,
            'designation' => $employee->designation_name ?? null,
        ];

        $request->session()->regenerate();
        $request->session()->put('admin', $sessionUser);
        $request->session()->put('permissions', $permissions);

        // Redirect according to role
        switch ((int) $user->role_id) {
            case 1:
                return redirect()->route('superadmin.dashboard');

            case 2:
                return redirect()->route('company.dashboard');

            case 3:
                return redirect()->route('hr.dashboard');

            case 4:
                return redirect()->route('employee.dashboard');

            default:
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Invalid user role.');
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin');
        $request->session()->forget('permissions');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgot_password()
    {
        return view('home.forgot_password');
    }

    public function send_password_reset(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        $user = DB::table('users')->where('email', strtolower(trim($request->email)))->first();

        if ($user) {
            $this->sendPasswordSetupEmail($user);
        }

        return back()->with('success', 'If an account exists with this email, a password reset link will be sent.');
    }

    public function sendPasswordSetupEmail(object $user): bool
    {
        try {
            $plainToken = Str::random(64);

            DB::table('password_reset_tokens')->where('user_id', $user->id)->delete();

            DB::table('password_reset_tokens')->insert([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addMinutes(30),
                'created_at' => now(),
            ]);

            $resetUrl = route('password.reset', ['token' => $plainToken]);

            $message = view('mail_template.password_reset', [
                'name' => $user->name,
                'email' => $user->email,
                'resetUrl' => $resetUrl,
                'expiresIn' => 30,
            ])->render();

            $sent = send_mail($user->email, [], 'Reset Your Hrorbit Password', $message, null, null, 'Hrorbit Password Reset');

            if (!$sent) {
                DB::table('password_reset_tokens')->where('user_id', $user->id)->delete();
            }

            return (bool) $sent;
        } catch (\Throwable $e) {
            Log::error('Hrorbit password reset email failed: ' . $e->getMessage());
            DB::table('password_reset_tokens')->where('user_id', $user->id)->delete();
            return false;
        }
    }

    public function reset_password(string $token)
    {
        $tokenRecord = DB::table('password_reset_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (!$tokenRecord || now()->greaterThan($tokenRecord->expires_at)) {
            if ($tokenRecord) {
                DB::table('password_reset_tokens')->where('id', $tokenRecord->id)->delete();
            }

            return redirect()->route('password.request')->with('error', 'This password reset link is invalid or has expired.');
        }

        $user = DB::table('users')->where('id', $tokenRecord->user_id)->first();

        if (!$user) {
            DB::table('password_reset_tokens')->where('id', $tokenRecord->id)->delete();
            return redirect()->route('password.request')->with('error', 'The account associated with this link could not be found.');
        }

        return view('home.reset_password', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    public function update_password(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = DB::table('users')
            ->where('email', strtolower(trim($request->email)))
            ->first();

        if (!$user) {
            return back()->with('error', 'Invalid password reset request.');
        }

        $tokenRecord = DB::table('password_reset_tokens')
            ->where('user_id', $user->id)
            ->where('token_hash', hash('sha256', $request->token))
            ->first();

        if (!$tokenRecord || now()->greaterThan($tokenRecord->expires_at)) {
            if ($tokenRecord) {
                DB::table('password_reset_tokens')->where('id', $tokenRecord->id)->delete();
            }

            return redirect()->route('password.request')->with('error', 'This password reset link is invalid or has expired.');
        }

        try {
            DB::transaction(function () use ($user, $tokenRecord, $request) {
                DB::table('users')->where('id', $user->id)->update([
                    'password' => encryptPassword($request->password),
                    'updated_at' => now(),
                ]);

                DB::table('password_reset_tokens')->where('id', $tokenRecord->id)->delete();
            });

            return redirect()->route('login')->with('success', 'Your password has been updated successfully. You can now log in.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Unable to update your password. Please try again.');
        }
    }

    
     public function setup_password($token)
    {
         
        $setup = DB::table('password_reset_tokens')
            ->join('users', 'users.id', '=', 'password_reset_tokens.user_id')
            ->where('password_reset_tokens.token_hash', $token)
            ->whereNull('password_reset_tokens.used_at')
            // ->where('password_reset_tokens.expires_at', '>', now())
            ->whereNull('users.email_verified_at')
            ->select('users.name', 'users.email')
            ->first();


        if (!$setup) {
            return view('home.setup-password', ['invalidToken' => true]);
        }

        return view('home.setup-password', [
            'invalidToken' => false,
            'employeeName' => $setup->name,
            'token' => $token
        ]);
    }

    public function setup_password_store(Request $request, $token)
    {
        $request->validate(['password' => 'required|string|min:8|confirmed', ], 
            ['password.confirmed' => 'Password confirmation does not match.',]
        );

        try {
            $activated = DB::transaction(function () use ($request, $token) {
                // $tokenHash = hash('sha256', $token);

                $setupToken = DB::table('password_reset_tokens')
                    ->where('token_hash', $token)
                    ->whereNull('used_at')
                    // ->where('expires_at', '>', now())
                    ->lockForUpdate()
                    ->first();

                if (!$setupToken) {
                    return false;
                }

                $user = DB::table('users')
                    ->where('id', $setupToken->user_id)
                    ->where('status_id', 4)
                    ->whereNull('email_verified_at')
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    return false;
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'password' => encryptPassword($request->password),
                        'status_id' => 1,
                        'email_verified_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('password_reset_tokens')
                    ->where('user_id', $user->id)
                    ->whereNull('used_at')
                    ->update([
                        'used_at' => now(),
                    ]);

                return true;
            });

            if (!$activated) {
                return view('home.setup-password', ['invalidToken' => true]);
            }

            return redirect('login')->with('success', 'Your password has been created successfully. You can now log in.');

        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Unable to set your password. Please try again.');
        }
    }
}