@extends('home/common/template')
@section('title')
    <title>Home</title>
@endsection
@section('content')
    <div data-bs-spy="scroll" data-bs-target="#scroll-nav" data-bs-offset="0" class="scrollspy-example" tabindex="0">
        
        <!-- Hero Section -->
        <section class="hero-section">

            <!-- background Images -->
            <div class="hero-bg1 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/hero-bg1.png" class="img-fluid" alt="bg">
            </div>
            <div class="hero-bg2 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/hero-bg2.webp" class="img-fluid" alt="bg">
            </div>
            <div class="hero-bg3 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/hero-bg3.webp" class="img-fluid" alt="bg">
            </div>
            <!-- /background Images -->

            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-md-12">
                        <div class="banner-users mb-4 d-flex wow fadeInUp" data-wow-delay="0.3s">
                            <div class="avatar-list-stacked avatar-group-lg me-2"> 
                                <span class="avatar avatar-lg rounded-circle border-0"><img src="{{ url('/') }}/assets/img/profile/avatar-06.webp" class="img-fluid rounded-circle border border-white" alt="Img"></span>
                                <span class="avatar avatar-lg rounded-circle border-0"><img src="{{ url('/') }}/assets/img/profile/avatar-07.webp" class="img-fluid rounded-circle border border-white" alt="Img"></span>
                                <span class="avatar avatar-lg rounded-circle border-0"><img src="{{ url('/') }}/assets/img/profile/avatar-05.webp" class="img-fluid rounded-circle border border-white" alt="Img"></span>
                            </div>
                            <div>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center me-2">
                                        <i class="ti ti-star-filled text-primary"></i>
                                        <i class="ti ti-star-filled text-primary"></i>
                                        <i class="ti ti-star-filled text-primary"></i>
                                        <i class="ti ti-star-filled text-primary"></i>
                                        <i class="ti ti-star-filled text-primary"></i>
                                    </div>
                                    <p>5.0 Ratings</p>
                                </div>
                                <h6 class="fs-16">325k Satisfied Customers</h6>
                            </div>
                        </div>
                        <h1 class="mb-2 wow fadeInUp" data-wow-delay="0.5s">
                            Future-Ready HR for a Dynamic Workplace.
                        </h1>
                        <p class="wow fadeInUp" data-wow-delay="0.7s">Prepare your HR department for the future with our adaptable HRMS, designed to meet the needs of a dynamic workplace</p>
                        <a href="javascript:void(0);" class="d-inline-flex align-items-center btn btn-primary wow fadeInUp" data-wow-delay="0.9s">Book a Demo <i class="ti ti-arrow-right ms-1"></i></a>
                    </div>
                    <div class="col-md-7">
                        <div class="banner-img d-none d-lg-block wow slideInRight" data-wow-offset="10">
                            <img src="{{ url('/') }}/assets/img/inner-pages/hero-img.webp" class="img-fluid" alt="Img">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Hero Section -->

        <!-- Best Feature Section -->
        <section class="best-feature" id="features">

            <!-- background Images -->
            <span class="circle-1 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/circle-1.webp" class="img-fluid" alt="bg">
            </span>
            <span class="wave d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/wave.webp" class="img-fluid" alt="bg">
            </span>
            <!-- /background Images -->

            <div class="container">
                <div class="section-header wow fadeInUp" data-wow-delay="2s">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h1 class="text-center mb-3">SmartHR Providing You Best Features</h1>
                            <p class="text-center">Looking to automate HR management template? SmartHR is for you. This is a project management
                            and HR automation template that can be used for the HRMS system.</p>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-3 col-12 wow slideInLeft" data-wow-duration="2s">
                            <div class="feature-left mb-3">
                                <span class="feature-icon rounded-circle icon-warning mb-1">
                                    <i class="fas fa-cubes fs-25"></i>
                                </span>
                                <h3 class="mb-1 display-4">Advanced Features</h3>
                                <p class="mb-1">Advanced features tools like graphs,
                                    charts, invoices, video & audio call's,
                                    projects, etc.
                                </p>
                            </div>
                            <div class="feature-left mb-3">
                                <span class="feature-icon rounded-circle icon-pink mb-1">
                                    <i class="fas fa-laptop fs-25"></i>
                                </span>
                                <h3 class="mb-1 display-4">More Flexible</h3>
                                <p class="mb-1">Advanced features tools like graphs,
                                    charts, invoices, video & audio call's,
                                    projects, etc.
                                </p> 
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12 wow fadeInUp" data-wow-duration="2s">
                                <div class="feature-img d-none d-md-block">
                                    <img src="{{ url('/') }}/assets/img/inner-pages/feature.webp" class="img-fluid" alt="">
                                </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-12 wow slideInRight" data-wow-duration="2s">
                            <div class="feature-right mb-3">
                                <span class="feature-icon rounded-circle icon-warning mb-1">
                                    <i class="fas fa-eye fs-25"></i>
                                </span>
                                <h3 class="mb-1 display-4">Retina Ready</h3>
                                <p class="mb-1">Collaborate over projects with your
                                    team and clients optimised for
                                    mobile and tablet don't let slow
                                    page speeds drive
                                </p>
                            </div>
                            <div class="feature-right mb-3">
                                <span class="feature-icon rounded-circle icon-pink mb-1">
                                    <i class="fas fa-code fs-25"></i>
                                </span>
                                <h3 class="mb-1 display-4">Clean Codes</h3>
                                <p class="mb-1">Well tested, well documented and
                                    W3 validated code. Developers can
                                    take advantage immediately.
                                </p>  
                            </div>
                        </div>
                    </div>
            </div>
        </section>
        <!-- /Best Feature Section -->

        <!-- Core Feature Section -->
         <section class="core-feature">
            <div class="container">
                <div class="section-header wow fadeInUp" data-wow-duration="2s">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h1 class="text-center text-white mb-3">Our Core Features</h1>
                            <p class="text-center text-white">
                                Looking to automate HR management template? SmartHR is for you. This is a project management and HR automation template that can be used for the HRMS system.
                            </p>
                        </div>
                    </div>
                </div>
      
            </div>
        
         </section>
         <!-- /Core Feature Section -->

        <!-- Tab Section -->
        <div class="tabs list-detail">
            <span class="circle-2">
                <img src="{{ url('/') }}/assets/img/bg/circle-2.webp" class="img-fluid" alt="bg">
            </span>
            <div class="container">
                <ul class="nav nav-pills features-list d-flex align-items-center justify-content-center mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-client" type="button" role="tab" aria-controls="pills-client" aria-selected="true">Client Management</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-employee" type="button" role="tab" aria-controls="pills-employee" aria-selected="false">Employee Management</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-project-tab" data-bs-toggle="pill" data-bs-target="#pills-project" type="button" role="tab" aria-controls="pills-project" aria-selected="false">Project Management</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="chats-calls-tab" data-bs-toggle="pill" data-bs-target="#chats-calls" type="button" role="tab" aria-controls="chats-calls" aria-selected="false">Chats & Calls</button>
                    </li>
                    {{-- <li class="nav-item" role="presentation">
                        <button class="nav-link" id="crms-tab" data-bs-toggle="pill" data-bs-target="#crms" type="button" role="tab" aria-controls="crms" aria-selected="false">CRMS</button>
                    </li> --}}
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="super-admin-tab" data-bs-toggle="pill" data-bs-target="#super-admin" type="button" role="tab" aria-controls="super-admin" aria-selected="false">Super Admin</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="events-module-tab" data-bs-toggle="pill" data-bs-target="#events-module" type="button" role="tab" aria-controls="events-module" aria-selected="false">Project Module</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">			
                    <div class="tab-pane fade show active" id="pills-client" role="tabpanel" aria-labelledby="pills-home-tab">
						<img src="{{ url('/') }}/assets/img/inner-pages/core-feature-01.webp" alt="core-features">
					</div>
                    <div class="tab-pane fade" id="pills-employee" role="tabpanel" aria-labelledby="pills-profile-tab">
						<img src="{{ url('/') }}/assets/img/inner-pages/core-feature-02.webp" alt="core-features">
					</div>
                    <div class="tab-pane fade" id="pills-project" role="tabpanel" aria-labelledby="pills-project-tab">
                        <img src="{{ url('/') }}/assets/img/inner-pages/core-feature-03.webp" alt="core-features">
                    </div>
                    <div class="tab-pane fade" id="chats-calls" role="tabpanel" aria-labelledby="chats-calls-tab">
                        <img src="{{ url('/') }}/assets/img/inner-pages/core-feature-04.webp" alt="core-features">
                    </div>
                    <div class="tab-pane fade" id="crms" role="tabpanel" aria-labelledby="crms-tab">
                        <img src="{{ url('/') }}/assets/img/inner-pages/core-feature-05.webp" alt="core-features">
                    </div>
                    <div class="tab-pane fade" id="super-admin" role="tabpanel" aria-labelledby="super-admin-tab">
                        <img src="{{ url('/') }}/assets/img/inner-pages/core-feature-06.webp" alt="core-features">
                    </div>
                    <div class="tab-pane fade" id="events-module" role="tabpanel" aria-labelledby="events-module-tab">
                        <img src="{{ url('/') }}/assets/img/inner-pages/core-feature-07.webp" alt="core-features">
                    </div>
                </div>
            </div>
        </div>
        <!-- / Tab Section -->

        <!-- Feature Build Section -->
         <section class="feature-build">

            <!-- background Images -->
            <span class="circle-3 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/circle-3.webp" class="img-fluid" alt="bg">
            </span>
            <span class="stripe d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/stripe.webp" class="img-fluid" alt="bg">
            </span>
            <!-- /background Images -->

            <div class="container">
                <div class="section-header wow fadeInUp" data-wow-duration="2s">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h1 class="text-center mb-3">Features that help you build better </h1>
                            <p class="text-center">
                                Looking to automate HR management template? SmartHR is for you. This is a project management
                                and HR automation template that can be used for the HRMS system.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Feature card -->
                <div class="row">
                    <div class="col-12 col-lg-12">
                        <div class="owl-carousel pricing-slider">
                            <div class="item">
                                <div class="card">
                                    <span class="ellipse-1">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-01.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <span class="ellipse-2">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-02.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <div class="card-body text-center">
                                            <span class="build-icon rounded-circle bg-light">
                                                <i class="fas fa-folder-open"></i>
                                            </span>
                                            <h3 class="mb-2">
                                                File Manager
                                            </h3>
                                            <p class="text-gray-6">
                                                Effortlessly manage documents with our powerful File Manager, designed for seamless organization
                                            </p>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="card">
                                    <span class="ellipse-1">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-01.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <span class="ellipse-2">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-02.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <div class="card-body text-center">
                                            <span class="build-icon rounded-circle bg-light">
                                                <i class="fa-solid fa-envelope-open-text"></i>
                                            </span>
                                            <h3 class="mb-2">
                                                Contacts and Email
                                            </h3>
                                            <p class="text-gray-6">
                                                Manage contacts and emails effortlessly with our advanced tools, ensuring seamless communication
                                            </p>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="card">
                                    <span class="ellipse-1">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-01.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <span class="ellipse-2">
                                        <img src="{{ url('/') }}/assets/img/bg/ellipse-02.webp" class="img-fluid" alt="bg">
                                    </span>
                                    <div class="card-body text-center">
                                            <span class="build-icon rounded-circle bg-light">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                            <h3 class="mb-2">
                                                Timesheet & Overtime
                                            </h3>
                                            <p class="text-gray-6">
                                                Track, manage, and organize employee work hours effortlessly with our Timesheets feature
                                            </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Feature card -->
            </div>
         </section>
         <!-- /Feature Build Section -->

         <!-- Pricing Section -->
          <section class="pricing-section" id="pricing">

            <!-- background Images -->
            <span class="wave-2 d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/wave-2.webp" class="img-fluid" alt="bg">
            </span>
            <span class="grid d-none d-lg-block">
                <img src="{{ url('/') }}/assets/img/bg/grid.webp" class="img-fluid" alt="bg">
            </span>
            <!-- /background Images -->

            <div class="container">
                <div class="section-header wow fadeInUp" data-wow-duration="2s">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h1>Pricing Section</h1>
                            <p>Choose Pricing Plans Which Suits Your Needs</p>
                        </div>
                    </div>
                </div>
                <div class="plan-tag d-flex justify-content-center align-items-center">
                    <h6 class="me-2 fs-18">Monthly</h6>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch">
                      </div>
                    <h6 class="fs-18">Yearly</h6>
                </div>
                <div class="row">
                    <div class="col-md-4 d-flex">
                        <div class="card shadow-none flex-fill">
                            <div class="card-body">
                                <h2 class="text-center">Free Plan</h2>
                                <div class="price-plan rounded-circle bg-light mb-3">
                                    <div>
                                        <h1 class="display-1 text-center mb-1">₹0</h1>
                                        <h6 class="fs-18 fw-weight-semibold text-center">Free Forever</h6>
                                    </div>
                                </div>
                                <p class="text-center text-dark mb-3">For individuals and small projects</p>
                                <div class="mb-3">
                                    <p class="text-gray-9 fw-medium">Includes :</p>
                                    <ul>
                                        <li><i class="ti ti-check text-success me-2"></i>Centralized employee database</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 users allowed per subscription</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 user permissions</li>
                                        <li><i class="ti ti-x text-danger me-2"></i>Clock-in/clock-out functionality</li>
                                        <li><i class="ti ti-x text-danger me-2"></i>Monitor key Monthly Reports</li>
                                    </ul>
                                </div>
                                <a href="javascript:void(0);" class="btn btn-primary d-flex align-items-center justify-content-center mb-3">Get Started Free</a>
                                <p class="text-dark text-center">No hidden charges!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex">
                        <div class="card shadow-none flex-fill">
                            <div class="card-body">
                                <h2 class="text-center">Plus Plan</h2>
                                <div class="price-plan rounded-circle bg-light mb-3">
                                    <div>
                                        <h1 class="display-1 text-center mb-1">₹10</h1>
                                        <h6 class="fs-18 fw-weight-semibold text-center">User/Month</h6>
                                    </div>
                                </div>
                                <p class="text-center text-dark mb-3">For small teams with simple workflows</p>
                                <div class="mb-3">
                                    <p class="text-gray-9 fw-medium">Includes :</p>
                                    <ul>
                                        <li><i class="ti ti-check text-success me-2"></i>Centralized employee database</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 users allowed per subscription</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 user permissions</li>
                                        <li><i class="ti ti-check text-success me-2"></i>Clock-in/clock-out functionality</li>
                                        <li><i class="ti ti-x text-danger me-2"></i>Monitor key Monthly Reports</li>
                                    </ul>
                                </div>
                                <a href="javascript:void(0);" class="btn btn-primary d-flex align-items-center justify-content-center mb-3">Choose Plan</a>
                                <p class="text-dark text-center">No hidden charges!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex">
                        <div class="card shadow-none flex-fill">
                            <div class="card-body">
                                <h2 class="text-center">Advance Plan</h2>
                                <div class="price-plan rounded-circle bg-light mb-3">
                                    <div>
                                        <h1 class="display-1 text-center mb-1">₹50</h1>
                                        <h6 class="fs-18 fw-weight-semibold text-center">User/Month</h6>
                                    </div>
                                </div>
                                <p class="text-center text-gray-9 mb-3">For medium to large teams </p>
                                <div class="mb-3">
                                    <p class="text-gray-9 fw-medium">Includes :</p>
                                    <ul>
                                        <li><i class="ti ti-check text-success me-2"></i>Centralized employee database</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 users allowed per subscription</li>
                                        <li><i class="ti ti-check text-success me-2"></i>1 user permissions</li>
                                        <li><i class="ti ti-check text-success me-2"></i>Clock-in/clock-out functionality</li>
                                        <li><i class="ti ti-check text-success me-2"></i>Monitor key Monthly Reports</li>
                                    </ul>
                                </div>
                                <a href="javascript:void(0);" class="btn btn-primary d-flex align-items-center justify-content-center mb-3">Choose Plan</a>
                                <p class="text-dark text-center">No hidden charges!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </section>
          <!-- /Pricing Section -->

          <!-- Testimonial Section -->
           <section class="testimonial-section" id="reviews">
                <div class="container">
                    <div class="section-header wow fadeInUp" data-wow-duration="2s">
                        <div class="row justify-content-center">
                            <div class="col-md-5">
                                <h1 class="text-white">What Our Customers Are
                                    Talking About</h1>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <p class="text-white">Looking to automate HR management template? SmartHR is for you. This is a project management
                                    and HR automation template that can be used for the HRMS system.</p>
                            </div>
                        </div>
                    </div>
                    
                <div class="owl-carousel cr-slider pricing-slider  slide-arrows" data-aos="fade-up" data-aos-duration="2000">
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><img src="{{ url('/') }}/assets/img/icon/quote.webp" alt="img"></div>
                        <div class="testimonial-section card-body">
                            <span class="user-name">A</span>
                            <h2 class="mb-3">Andrew Fetcher</h2>
                            <div class="ratings-icon mb-3">
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                            </div>
                            <p class="text-truncate line-clamb-2 text-gray-6">The platform’s reporting tools give us all the data we need, from attendance to team metrics, in one place</p>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><img src="{{ url('/') }}/assets/img/icon/quote.webp" alt="img"></div>
                        <div class="testimonial-section card-body">
                            <span class="user-name">J</span>
                            <h2 class="mb-3">Janet Stiles</h2>
                            <div class="ratings-icon mb-3">
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                            </div>
                            <p class="text-truncate line-clamb-2 text-gray-6">The onboarding process has been a breeze with this platform. New hires have a clear, step-by-step checklist that covers everything .</p>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><img src="{{ url('/') }}/assets/img/icon/quote.webp" alt="img"></div>
                        <div class="testimonial-section card-body">
                            <span class="user-name">D</span>
                            <h2 class="mb-3">Donnie Barkley</h2>
                            <div class="ratings-icon mb-3">
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                                <span class="ti ti-star-filled"></span>
                            </div>
                            <p class="text-truncate line-clamb-2 text-gray-6">The platform’s analytics are easy to understand, helping us track progress and make data-driven decisions more confidently.</p>
                        </div>
                    </div>
                </div>
                </div>
           </section>
           <!-- /Testimonial Section -->

           <!-- Blog Section -->
            <section class="blog-section">

                <!-- background Images -->
                <span class="blog-left d-none d-lg-block">
                    <img src="{{ url('/') }}/assets/img/bg/blog-left.webp" class="img-fluid" alt="bg">
                </span>
                <span class="blog-right d-none d-lg-block">
                    <img src="{{ url('/') }}/assets/img/bg/blog-right.webp" class="img-fluid" alt="bg">
                </span>
                <!-- /background Images -->

                <div class="container">
                    <div class="section-header wow fadeInUp" data-wow-duration="2s">
                        <div class="row justify-content-center">
                            <div class="col-md-5">
                                <h1>Checkout What’s Going
                                    on in Our Blog</h1>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <p>Looking to automate HR management template? SmartHR is for you. This is a project management
                                    and HR automation template that can be used for the HRMS system.</p>
                            </div>
                        </div>
                    </div>
                    <div class="blog-card row">
                        <div class="col-md-4 d-flex">
                            <div class="card flex-fill wow fadeInUp" data-wow-duration="2s">
                                <div class="card-body p-0">
                                    <span>
                                        <img src="{{ url('/') }}/assets/img/blogs/blog-01.webp" class="blog-imgs img-fluid rounded-top" alt="Img">
                                        <span class="blog-date badge badge-light text-gray-9 p-2">
                                            <i class="ti ti-calendar me-1"></i>22 Nov 2024
                                        </span>
                                    </span>
                                    <div class="blog-content">
                                        <span class="ellipse-4">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-03.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <span class="ellipse-3">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-04.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <h5 class="mb-2">Top 10 Features Every HR Admin Template Should Have</h5>
                                        <p class="text-truncate line-clamb-3 mb-3">Discuss essential features like employee management, payroll processing, leave tracking...</p>
                                        <a href="javascript:void(0);" class="read-btn btn btn-white d-flex align-items-center justify-content-center border border-primary text-primary">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 d-flex">
                            <div class="card flex-fill wow fadeInUp" data-wow-duration="3s">
                                <div class="card-body p-0">
                                    <span>
                                        <img src="{{ url('/') }}/assets/img/blogs/blog-03.webp" class="blog-imgs img-fluid rounded-top" alt="Img">
                                        <span class="blog-date badge badge-light text-gray-9 p-2">
                                            <i class="ti ti-calendar me-1"></i>22 Nov 2024
                                        </span>
                                    </span>
                                    <div class="blog-content">
                                        <span class="ellipse-4">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-03.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <span class="ellipse-3">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-04.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <h5 class="mb-2">Transforming Onboarding: Why the HR Platform is Essential for New Hires</h5>
                                        <p class="text-truncate line-clamb-3 mb-3">Explain how a streamlined onboarding process can improve new hire satisfaction and retention.</p>
                                       
                                        <a href="javascript:void(0);" class="read-btn btn btn-white d-flex align-items-center justify-content-center border border-primary text-primary">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex">
                            <div class="card flex-fill wow fadeInUp" data-wow-duration="4s">
                                <div class="card-body p-0">
                                    <span>
                                        <img src="{{ url('/') }}/assets/img/blogs/blog-02.webp" class="blog-imgs img-fluid rounded-top" alt="Img">
                                        <span class="blog-date badge badge-light text-gray-9 p-2">
                                            <i class="ti ti-calendar me-1"></i>22 Nov 2024
                                        </span>
                                    </span>
                                    <div class="blog-content">
                                        <span class="ellipse-4">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-03.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <span class="ellipse-3">
                                            <img src="{{ url('/') }}/assets/img/bg/ellipse-04.webp" class="img-fluid" alt="bg">
                                        </span>
                                        <h5 class="mb-2">Enhancing Compliance and Document Security with an HR Admin Platform</h5>
                                        <p class="text-truncate line-clamb-3 mb-3">Discuss how the platform helps HR teams manage compliance and data security more effectively.</p>
                                        <a href="javascript:void(0);" class="read-btn btn btn-white d-flex align-items-center justify-content-center border border-primary text-primary">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="subscribe wow fadeInUp" data-wow-duration="2s" id="contactus">
                        <span class="sub-left d-none d-lg-block">
                            <img src="{{ url('/') }}/assets/img/bg/subscribe-left.webp" class="img-fluid" alt="bg">
                        </span>
                        <span class="sub-right d-none d-lg-block">
                            <img src="{{ url('/') }}/assets/img/bg/subscribe-right.webp" class="img-fluid" alt="bg">
                        </span>
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <h1 class="text-white">Subscribe Our Newsletter</h1>
                                <p class="mb-4">Subscribe to our newsletter and never miss our designs, latest news, etc.,</p>
                                <div class="input-group form-control">
                                    <span class="avatar avatar-lg bg-primary flex-shrink-0">
                                        <i class="fa-solid fa-envelope-open-text fs-25"></i>
                                    </span>
                                    <input type="email" class="form-control mx-2 border-0" placeholder="Enter Email Address">
                                    <a href="javascript:void(0);" class="btn btn-primary d-flex align-items-center justify-content-center">Subscribe</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- /Blog Section -->


            <!-- Footer -->
            <footer class="footer-one">
                <div class="container">
                    <div class="footer-top row align-items-center row-gap-3">
                        <div class="col-md-4">
                            <span class="wow fadeInUp" data-wow-duration="2s">
                                <img src="{{ url('/') }}/assets/img/logo.svg" alt="">
                            </span>
                            <p class="my-4 wow fadeInUp" data-wow-duration="2s">Prepare your HR department for the future with our adaptable HRMS, designed to meet the needs of a dynamic workplace and foster a culture of continuous improvement.</p>
                            <div class="footer-icon d-flex align-items-center wow fadeInUp" data-wow-duration="2s">
                                <a href="#" class="avatar avatar-md rounded-circle me-2"><i class="ti ti-brand-facebook fs-16"></i></a>
                                <a href="#" class="avatar avatar-md rounded-circle me-2"><i class="ti ti-brand-x fs-16"></i></a>
                                <a href="#" class="avatar avatar-md rounded-circle me-2"><i class="ti ti-brand-instagram fs-16"></i></a>
                                <a href="#" class="avatar avatar-md rounded-circle me-2"><i class="ti ti-brand-linkedin fs-16"></i></a>
                            </div>
                        </div>
                        <div class="col-md-8 ">
                            <div class="footer-links row row-gap-3">
                                <div class="col-md-3 col-sm-3 wow slideInRight" data-wow-duration="2s">
                                    <h5>Useful Pages</h5>
                                    <ul>
                                        <li><a href="javascript:void(0);">Products</a></li>
                                        <li><a href="javascript:void(0);">Features</a></li>
                                        <li><a href="javascript:void(0);">Integrations</a></li>
                                        <li><a href="javascript:void(0);">Pricing</a></li>
                                        <li><a href="javascript:void(0);">Contact</a> </li>
                                    </ul>
                                </div>
                                <div class="col-md-3 col-sm-3 wow slideInRight" data-wow-duration="3s">
                                    <h5>Company</h5>
                                    <ul>
                                        <li><a href="javascript:void(0);">About</a></li>
                                        <li><a href="javascript:void(0);">Blogs</a></li>
                                        <li><a href="javascript:void(0);">Blogs Details</a></li>
                                        <li><a href="javascript:void(0);">Testimonials</a></li>
                                        <li><a href="javascript:void(0);">Log In</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-3 col-sm-3 wow slideInRight" data-wow-duration="4s">
                                    <h5>Quick Links</h5>
                                    <ul>
                                        <li><a href="javascript:void(0);">Services</a></li>
                                        <li><a href="javascript:void(0);">Careers</a></li>
                                        <li><a href="javascript:void(0);">Clients</a></li>
                                        <li><a href="javascript:void(0);">Resources</a></li>
                                        <li><a href="javascript:void(0);">Enquiry </a> </li>
                                    </ul>
                                </div>
                                <div class="col-md-3 col-sm-3 wow slideInRight" data-wow-duration="5s">
                                    <h5>Modules</h5>
                                    <ul>
                                        <li><a href="javascript:void(0);">Payment gateways</a></li>
                                        <li><a href="javascript:void(0);">Applications</a></li>
                                        <li><a href="javascript:void(0);">Management</a></li>
                                        <li><a href="javascript:void(0);">FAQ</a></li>
                                        <li><a href="javascript:void(0);">Features</a> </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer-bottom">
                        <div class="row justify-content-between align-items-center flex-wrap row-gap-3">
                            <div class="col-md-6">
                                <p class="copy-right text-gray-9">Copyright @ 2026  SmartHR. All Rights Reserved</p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-sm-end justify-content-center">
                                    <a href="javascript:void(0);" class="mb-0 me-3 text-gray-9">Refund Policy</a>
                                    <a href="javascript:void(0);" class="mb-0 me-3 text-gray-9">Privacy Policy</a>
                                    <a href="javascript:void(0);" class="text-gray-9">Terms & Conditions</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- /Footer -->

    </div>
@endsection