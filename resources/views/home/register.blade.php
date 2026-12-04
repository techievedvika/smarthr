<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="Hrorbit - Management">
    <title>Create Account | Hrorbit</title>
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
        padding: 60px 0;
    }

    .auth-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #eee;
        box-shadow: 0 15px 50px rgba(33, 33, 31, .09);
    }

    .auth-brand-panel {
        height: 100%;
        padding: 45px 35px;
        background: #21211f;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .auth-brand-panel:after {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c0222f, #f0592f);
        opacity: .2;
        bottom: -120px;
        left: -100px;
    }

    .auth-brand-panel h2 {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.35;
        position: relative;
    }

    .auth-brand-panel p {
        color: #d3d3d0;
        line-height: 1.8;
        position: relative;
    }

    .auth-brand-icon {
        color: #f0592f;
        font-size: 42px;
        margin-bottom: 24px;
        position: relative;
    }

    .auth-form-panel {
        padding: 40px 42px;
    }

    .auth-form-panel h3 {
        color: #21211f;
        font-weight: 700;
    }

    .auth-subtitle {
        color: #777;
        margin-bottom: 25px;
    }

    .auth-label {
        color: #21211f;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .auth-input {
        min-height: 46px;
        border: 1px solid #e2e2e2;
        border-radius: 10px;
        padding: 11px 13px;
    }

    .auth-input:focus {
        border-color: #f0592f;
        box-shadow: 0 0 0 3px rgba(240, 89, 47, .10);
    }

    .auth-btn {
        background: #f0592f;
        color: #fff;
        border: none;
        border-radius: 10px;
        min-height: 49px;
        font-weight: 600;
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
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #777;
        cursor: pointer;
    }

    .auth-password-wrap .auth-input {
        padding-right: 42px;
    }

    @media (max-width: 767px) {
        .auth-page {
            padding: 30px 0;
        }

        .auth-form-panel {
            padding: 28px 22px;
        }
    }
</style>
<section class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="auth-card">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-brand-panel">
                                <i class="ti ti-building-community auth-brand-icon"></i>
                                <h2>Build a Better Workplace.</h2>
                                <p class="mt-3">Create your company workspace and bring your employee management, attendance, leave and payroll into one place.</p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="auth-form-panel">
                                <h3>Create Your Account</h3>
                                <p class="auth-subtitle">Set up your company HR workspace.</p>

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

                                <form method="POST" action="{{ route('register_submit') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="company_name" class="auth-label">Company Name *</label>
                                        <input type="text" id="company_name" name="company_name" class="form-control auth-input" placeholder="Enter company name" value="{{ old('company_name') }}" maxlength="150" autocomplete="organization" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="name" class="auth-label">Your Full Name *</label>
                                        <input type="text" id="name" name="name" class="form-control auth-input" placeholder="Enter full name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="auth-label">Work Email *</label>
                                            <input type="email" id="email" name="email" class="form-control auth-input" placeholder="you@company.com" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="auth-label">Phone Number</label>
                                            <input type="tel" id="phone" name="phone" class="form-control auth-input" placeholder="Enter phone number" value="{{ old('phone') }}" maxlength="20" autocomplete="tel">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="auth-label">Password *</label>
                                            <div class="auth-password-wrap">
                                                <input type="password" id="password" name="password" class="form-control auth-input" placeholder="Minimum 8 characters" minlength="8" autocomplete="new-password" required>
                                                <button type="button" class="password-toggle" data-target="password" aria-label="Show password">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation" class="auth-label">Confirm Password *</label>
                                            <div class="auth-password-wrap">
                                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control auth-input" placeholder="Repeat password" minlength="8" autocomplete="new-password" required>
                                                <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Show password">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check mb-4">
                                        <input type="checkbox" class="form-check-input" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                                        <label class="form-check-label text-muted" for="terms">
                                            I agree to the <a href="javascript:void(0)" class="auth-link">Terms &amp; Conditions</a> and <a href="javascript:void(0)" class="auth-link">Privacy Policy</a>.
                                        </label>
                                    </div>
                                    <button type="submit" class="btn auth-btn w-100">Create Account</button>
                                    <p class="text-center mt-4 mb-0 text-muted">
                                        Already have an account?
                                        <a href="{{ route('login') }}" class="auth-link">Sign In</a>
                                    </p>
                                </form>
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
