
<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="Hrorbit - Management">
    <title>Login | Hrorbit</title>
	<link rel="shortcut icon" type="image/x-icon" href="{{ url('/') }}/assets/img/favicon.webp">
	<link rel="apple-touch-icon" sizes="180x180" href="{{ url('/') }}/assets/img/apple-touch-icon.png">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
	{{-- <link rel="stylesheet" href="{{ url('/') }}/assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="{{ url('/') }}/assets/plugins/fontawesome/css/all.min.css"> --}}
     <link rel="stylesheet" href="{{ url('/') }}/assets/plugins/aos/aos.css">
     <link rel="stylesheet" href="{{ url('/') }}/assets/css/animate.css">
     <link rel="stylesheet" href="{{ url('/') }}/assets/plugins/owlcarousel/owl.carousel.min.css">
	<link rel="stylesheet" href="{{ url('/') }}/assets/css/style.css">
</head>

<style>
    .auth-page {
        background: #f8f7f5;
        padding: 70px 0;
        min-height: 75vh;
        display: flex;
        align-items: center;
    }

    .auth-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(33, 33, 31, .09);
        border: 1px solid #eee;
    }

    .auth-brand-panel {
        background: #21211f;
        color: #fff;
        padding: 55px 40px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .auth-brand-panel:before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c0222f, #f0592f);
        opacity: .20;
        right: -100px;
        top: -70px;
    }

    .auth-brand-panel h2 {
        font-size: 34px;
        font-weight: 700;
        line-height: 1.3;
        position: relative;
    }

    .auth-brand-panel p {
        color: #d3d3d0;
        line-height: 1.8;
        position: relative;
    }

    .auth-brand-icon {
        font-size: 42px;
        color: #f0592f;
        margin-bottom: 25px;
        position: relative;
    }

    .auth-form-panel {
        padding: 45px 45px;
    }

    .auth-form-panel h3 {
        color: #21211f;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-subtitle {
        color: #777;
        margin-bottom: 28px;
    }

    .auth-label {
        color: #21211f;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .auth-input {
        min-height: 48px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .auth-input:focus {
        border-color: #f0592f;
        box-shadow: 0 0 0 3px rgba(240, 89, 47, .10);
    }

    .auth-btn {
        background: #f0592f;
        color: #fff;
        border: 0;
        border-radius: 10px;
        min-height: 49px;
        font-weight: 600;
        transition: .2s;
    }

    .auth-btn:hover {
        background: #c0222f;
        color: #fff;
    }

    .auth-link {
        color: #c0222f;
        font-weight: 600;
        text-decoration: none;
    }

    .auth-link:hover {
        color: #f0592f;
    }

    .auth-password-wrap {
        position: relative;
    }

    .auth-password-wrap .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #777;
        cursor: pointer;
    }

    .auth-password-wrap .auth-input {
        padding-right: 45px;
    }

    @media (max-width: 767px) {
        .auth-page {
            padding: 35px 0;
        }

    
        .auth-brand-panel {
            padding: 30px 25px;
        }

        .auth-brand-panel h2 {
            font-size: 26px;
        }

        .auth-form-panel {
            padding: 30px 22px;
        }
    }
</style>

<section class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="auth-card">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-brand-panel">
                                <i class="ti ti-users-group auth-brand-icon"></i>
                                <h2>Simplify HR.<br>Empower Your People.</h2>
                                <p class="mt-3">Manage employees, attendance, leave and payroll from one powerful HR workspace.</p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="auth-form-panel">
                                <h3>Welcome Back!</h3>
                                <p class="auth-subtitle">Sign in to continue to your HR workspace.</p>

                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if (session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        {{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if (session('warning'))
                                    <div class="alert alert-warning alert-dismissible fade show">
                                        {{ session('warning') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('admin_login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="auth-label" for="email">Email Address</label>
                                        <input type="email" id="email" name="email" class="form-control auth-input" placeholder="you@company.com" value="{{ old('email') }}" autocomplete="username" required autofocus>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <label class="auth-label" for="password">Password</label>
                                            <a href="{{ route('password.request') }}" class="auth-link small">Forgot Password?</a>
                                        </div>
                                        <div class="auth-password-wrap">
                                            <input type="password" id="password" name="password" class="form-control auth-input" placeholder="Enter your password" autocomplete="current-password" required>
                                            <button type="button" class="password-toggle" data-target="password" aria-label="Show password">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-check mb-4">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label text-muted" for="remember">Remember me</label>
                                    </div>
                                    <button type="submit" class="btn auth-btn w-100">Sign In</button>
                                    <p class="text-center mt-4 mb-0 text-muted">
                                        Don't have an account?
                                        <a href="{{ route('register') }}" class="auth-link">Create Account</a>
                                    </p>
                                </form>
                               @if (session('show_verification_form'))
                                <div class="text-center mt-4">
                                    <p class="text-muted mb-2">Didn't receive the verification email?</p>
                                    <form method="POST" action="{{ route('resend_verification') }}">
                                        @csrf
                                        <input type="email" name="email" class="form-control auth-input mb-2" placeholder="Enter your registered email" value="{{ old('email') }}" required>
                                        <button type="submit" class="btn btn-outline-secondary w-100">Resend Verification Email</button>
                                    </form>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('ti-eye', 'ti-eye-off');
                this.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                icon.classList.replace('ti-eye-off', 'ti-eye');
                this.setAttribute('aria-label', 'Show password');
            }
        });
    });
</script>
