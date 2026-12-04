
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Up Password | Hrorbit</title>
    <link rel="stylesheet" href="{{ asset('backend_assets/css/bootstrap.min.css') }}">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .setup-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 30px rgba(0,0,0,.07);
        }
        .brand {
            color: #f0592f;
            font-size: 27px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }
        .setup-icon {
            width: 65px;
            height: 65px;
            background: #fff0eb;
            color: #f0592f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 18px;
        }
        .btn-primary {
            background: #f0592f;
            border-color: #f0592f;
        }
        .btn-primary:hover {
            background: #d94a24;
            border-color: #d94a24;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="brand">Hrorbit</div>

        @if($invalidToken)
            <div class="text-center">
                <div class="setup-icon">!</div>
                <h4 class="mb-2">Invalid or Expired Link</h4>
                <p class="text-muted mb-4">This password setup link is invalid, expired or has already been used. Please contact your HR administrator for a new invitation.</p>
                <a href="{{ url('login') }}" class="btn btn-primary w-100">Go to Login</a>
            </div>
        @else
            <div class="text-center mb-4">
                <div class="setup-icon">✓</div>
                <h4 class="mb-2">Set Up Your Password</h4>
                <p class="text-muted mb-0">Welcome, {{ $employeeName }}! Create a password to activate your Hrorbit account.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('setup_password_store', ['token' => $token]) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter new password" minlength="8" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password" minlength="8" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Create Password & Activate Account</button>
            </form>

            <p class="text-muted text-center mt-4 mb-0" style="font-size:12px;">
                This secure link is valid for 24 hours and can only be used once.
            </p>
        @endif
    </div>
</body>
</html>
