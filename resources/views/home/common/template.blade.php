<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="Hrorbit - Management">
    @yield('title')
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
    @yield('style')
</head>

<body>

    <!-- Header Topbar-->
    <div class="header-topbar bg-gray-900">
        <div class="container">
            <div class="alert   bg-gray-900  fade show" role="alert">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="tel:+919942576886" class="d-flex align-items-center border-end border-primary-7 pe-2 me-2"><i class="ti ti-phone-filled fs-14 me-1"></i>+91 9942576886</a>
                        <a href="mailto:support@hrorbit.com" class="d-flex align-items-center"><i class="ti ti-mail-filled me-1 fs-14"></i>support@hrorbit.com</a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="javascript:void(0);" class="topbar-icon me-1"><i class="ti ti-brand-facebook"></i></a>
                        <a href="javascript:void(0);" class="topbar-icon me-1"><i class="ti ti-brand-instagram"></i></a>
                        <a href="javascript:void(0);" class="topbar-icon me-1"><i class="ti ti-brand-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /Header Topbar-->

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="offcanvas-info">
                <div class="offcanvas-wrap">
                    <div class="offcanvas-detail">
                        <div class="offcanvas-head d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ url('/') }}/index.html">
                                <img src="{{ url('/') }}/assets/img/logo.svg" alt="logo-img">
                            </a>
                            <div class="offcanvas-close">
                                <i class="ti ti-x"></i>
                            </div>
                        </div>
                        <div class="mobile-menu fix mb-3"></div>
                        <div class="offcanvas__contact">
                            <div class="mt-4">
                                <a href="javascript:void(0);" class="btn btn-primary btn-sm w-100">
                                    <i class="isax isax-magicpen5 text-white me-2"></i>Request Demo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-overlay"></div>
            <div class="header-nav">
                <div class="main-menu-wrapper">
                    <div class="navbar-logo">
                        <a class="logo-link header-logo" href="#home">
                            <img src="{{ url('/') }}/assets/img/logo.svg" class="logo logo-display" alt="Logo">
                        </a>
                    </div>
                    <nav id="mobile-menu">
                        <ul class="main-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="#features">Features</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#pricing">Pricing</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#reviews">Reviews</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#contactus">Contact us</a>
                            </li>
                        </ul>
                    </nav>
                    <div class="header-btn d-flex align-items-center gap-2">

                        {{-- Login Button --}}
                        <a href="{{ route('login') }}"
                        class="btn btn-outline-primary rounded btn-sm">
                            <i class="ti ti-login me-1"></i>
                            Login
                        </a>

                        {{-- Register Button --}}
                        <a href="{{ route('register') }}"
                        class="btn btn-primary-gradient rounded btn-sm">
                            <i class="ti ti-user-plus me-1"></i>
                            Register
                        </a>

                        {{-- Request Demo Button --}}
                        <a href="#contactus"
                        class="btn btn-primary-gradient rounded btn-sm">
                            <i class="isax isax-magicpen5 text-white me-2"></i>
                            Request Demo
                        </a>

                        {{-- Mobile Menu --}}
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar-menu">
                                <i class="ti ti-menu-deep text-primary fs-25"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- /Header -->
      @yield('content')   



    <div class="media-icons">
        <a href="https://wa.me/9184486754534" class="whatsap-icon" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="mailto:support@hrorbit.com" class="mail-icon"><i class="fa-regular fa-envelope"></i></a>
        {{-- <a href="https://join.skype.com/invite/KqfsfMbmDu9a" class="skype-icon" target="_blank"><i class="fa-brands fa-skype"></i></a> --}}
    </div>

    <div class="back-to-top">
        <a class="back-to-top-icon align-items-center justify-content-center d-flex show" href="#top"><i class="fa-solid fa-arrow-up"></i></a>
    </div>

    <!-- Cursor -->
    <div class="xb-cursor tx-js-cursor">
        <div class="xb-cursor-wrapper">
            <div class="xb-cursor--follower xb-js-follower"></div>
        </div>
    </div>
    <!-- /Cursor -->

       <!--Start of Tawk.to Script-->
       <script>
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/5d7c946e9f6b7a4457e1a16b/default';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    <!-- Jquery JS -->
    <script src="{{ url('/') }}/assets/js/jquery-3.7.1.min.js"></script>
    <script src="{{ url('/') }}/assets/js/bootstrap.bundle.min.js"></script>
    <script src="{{ url('/') }}/assets/js/wow.min.js"></script>
    <script src="{{ url('/') }}/assets/js/jquery.meanmenu.min.js"></script>
    <script src="{{ url('/') }}/assets/plugins/aos/aos.js"></script>
    <script src="{{ url('/') }}/assets/plugins/swiper/swiper-bundle.min.js"></script>
    <script src="{{ url('/') }}/assets/plugins/owlcarousel/owl.carousel.min.js"></script>
    <script src="{{ url('/') }}/assets/js/jquery.counterup.min.js"></script>
    <script src="{{ url('/') }}/assets/js/jquery.waypoints.min.js"></script>
    <script src="{{ url('/') }}/assets/js/cursor.js"></script>
    <script src="{{ url('/') }}/assets/js/script.js"></script>

</body>

</html>