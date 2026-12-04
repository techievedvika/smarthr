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
    private const STATUS_PENDING = 5;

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
                    'email' => $request->email,
                    'phone' => $request->phone,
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

        if ($user->company_id !== null) {
            $company = DB::table('companies')->where('id', $user->company_id)->first();

            if (!$company || (int) $company->status_id !== self::STATUS_ACTIVE || !$company->email_verified_at) {
                return back()->withInput($request->only('email'))->with('error', 'Your company account is inactive or not verified.');
            }
        }

        $sessionUser = (object) [
            'id' => $user->id,
            'company_id' => $user->company_id,
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'status_id' => $user->status_id,
        ];

        $request->session()->regenerate();
        $request->session()->put('admin', $sessionUser);

        return redirect()->intended(route('dashboard'))->with('success', 'Login successful!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
        // return redirect()->route('login')->with('success', 'You have been logged out successfully.');

    }
}