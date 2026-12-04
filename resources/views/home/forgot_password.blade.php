<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Hrorbit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
        .forgot-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 30px rgba(0,0,0,.07);
        }
        .brand {
            color: #f0592f;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }
        .forgot-icon {
            width: 65px;
            height: 65px;
            background: #fff0eb;
            color: #f0592f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }
        .btn-primary {
            background: #f0592f;
            border-color: #f0592f;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background: #d94a24;
            border-color: #d94a24;
        }
        .back-link {
            color: #f0592f;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: #d94a24;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="forgot-card">
        <div class="brand">Hrorbit</div>

       <div class="forgot-icon">
            <i class="fa-solid fa-lock"></i>
        </div>

        <div class="text-center">
            <h4 class="mb-2">Forgot Password?</h4>
            <p class="text-muted mb-4">Enter your registered email address to receive a password reset link.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter your email address" required autocomplete="email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Send Reset Link</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fas fa-arrow-left me-1"></i> Back to Login
            </a>
        </div>
    </div>
</body>
</html>