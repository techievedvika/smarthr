<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('title')
	<meta name="description" content="HrOrbit - Ideal for managing employee records, payroll, attendance, recruitment, and team performance with an intuitive and responsive design. Perfect for HR teams and business managers looking to streamline workforce management.">
	<meta name="keywords" content="admin dashboard">
	<meta name="author" content="Dreams Technologies">
	<meta name="robots" content="noindex, nofollow">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{ url('/') }}/backend_assets/img/apple-touch-icon.png">
	<!-- Favicon -->
	<link rel="icon" href="{{ url('/') }}/backend_assets/img/favicon.png" type="image/x-icon">
	<link rel="shortcut icon" href="{{ url('/') }}/backend_assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
	<!-- Theme Script js -->
	{{-- <script src="{{ url('/') }}/backend_assets/js/theme-script.js"></script> --}}

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/css/bootstrap.min.css">
	<!-- Feather CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/icons/feather/feather.css">
	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/tabler-icons/tabler-icons.min.css">
	<!-- Flatpickr CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/flatpickr/plugins/monthSelect/style.css">

	<!-- Fontawesome CSS -->
	{{-- <link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/fontawesome/css/fontawesome.min.css"> --}}
	{{-- <link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/fontawesome/css/all.min.css"> --}}

	<!-- Summernote CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/quill/quill.snow.css">
	<!-- Color Picker Css -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/flatpickr/flatpickr.min.css">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/plugins/tom-select/tom-select.bootstrap5.min.css">
	<link rel="stylesheet" href="{{ url('/') }}/backend_assets/css/style.css">
  @yield('style')

</head>

<body>

	<div id="global-loader"> <div class="page-loader"></div>	</div>

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<div class="header">
			<div class="main-header">

				<div class="header-left">
					<a href="index.html" class="logo">
						<img src="{{ url('/') }}/backend_assets/img/logo.svg" alt="Logo">
					</a>
					<a href="index.html" class="dark-logo">
						<img src="{{ url('/') }}/backend_assets/img/logo-white.svg" alt="Logo">
					</a>
				</div>

				<a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

				<div class="header-user">
					<div class="nav user-menu nav-list">

						<div class="me-auto d-flex align-items-center" id="header-search">
							<a id="toggle_btn" href="javascript:void(0);" class="btn btn-menubar me-2">
								<i class="ti 6ti-arrow-bar-to-left"></i>
							</a>
							<!-- Search -->
							<div class="input-group input-group-flat d-inline-flex me-2">
								<input type="text" class="form-control" placeholder="Search in HRMS">
								<span class="input-group-text">
									<kbd>CTRL + / </kbd>
								</span>
							</div>
							<!-- /Search -->
							<div class="dropdown crm-dropdown">
								<a href="#" class="btn btn-menubar me-2" data-bs-toggle="dropdown">
									<i class="ti ti-layout-grid"></i>
								</a>
								<div class="dropdown-menu dropdown-lg dropdown-menu-start">
									<div class="card mb-0 border-0 shadow-none">
										<div class="card-header">
											<h4>CRM</h4>
										</div>
										<div class="card-body pb-1">
											<div class="row">
												<div class="col-sm-6">
													<a href="contacts.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-user-shield text-default me-2"></i>Contacts
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
													<a href="deals-grid.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-heart-handshake text-default me-2"></i>Deals
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
													<a href="pipeline.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i
																class="ti ti-timeline-event-text text-default me-2"></i>Pipeline
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
												</div>
												<div class="col-sm-6">
													<a href="companies-grid.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-building text-default me-2"></i>Companies
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
													<a href="leads-grid.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-user-check text-default me-2"></i>Leads
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
													<a href="activity.html"
														class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-activity text-default me-2"></i>Activities
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<a href="profile-settings.html" class="btn btn-menubar">
								<i class="ti ti-settings-cog"></i>
							</a>
						</div>

						<!-- Horizontal Single -->
						<div class="sidebar sidebar-horizontal" id="horizontal-single">
							<div class="sidebar-menu">
								<div class="main-menu">
									<ul class="nav-menu">
										<li class="menu-title">
											<span>Main</span>
										</li>
										<li class="submenu">
											<a href="#">
												<i class="ti ti-smart-home"></i><span>Dashboard</span>
												<span class="menu-arrow"></span>
											</a>
											<ul>
												<li><a href="index.html">Admin Dashboard</a></li>
												<li><a href="attendance-dashboard.html">Attendance Dashboard</a></li>
												<li><a href="asset-dashboard.html">Asset Dashboard</a></li>
												<li><a href="help-desk-dashboard.html">Help Desk Dashboard</a></li>
												
											</ul>
										</li>
						
										<li class="submenu">
											<a href="#">
												<span>Authentication</span>
												<span class="menu-arrow"></span>
											</a>
											<ul>
												<li class="submenu"><a href="javascript:void(0);" class="">Login<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="login.html">Cover</a></li>
														<li><a href="login-2.html">Illustration</a></li>
														<li><a href="login-3.html">Basic</a></li>
													</ul>
												</li>
												<li class="submenu"><a href="javascript:void(0);" class="">Register<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="register.html">Cover</a></li>
														<li><a href="register-2.html">Illustration</a></li>
														<li><a href="register-3.html">Basic</a></li>
													</ul>
												</li>
												<li class="submenu"><a href="javascript:void(0);">Forgot Password<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="forgot-password.html">Cover</a></li>
														<li><a href="forgot-password-2.html">Illustration</a></li>
														<li><a href="forgot-password-3.html">Basic</a></li>
													</ul>
												</li>
												<li class="submenu"><a href="javascript:void(0);">Reset Password<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="reset-password.html">Cover</a></li>
														<li><a href="reset-password-2.html">Illustration</a></li>
														<li><a href="reset-password-3.html">Basic</a></li>
													</ul>
												</li>
												<li class="submenu"><a href="javascript:void(0);">Email
														Verification<span class="menu-arrow"></span></a>
													<ul>
														<li><a href="email-verification.html">Cover</a></li>
														<li><a href="email-verification-2.html">Illustration</a></li>
														<li><a href="email-verification-3.html">Basic</a></li>
													</ul>
												</li>
												<li class="submenu"><a href="javascript:void(0);">2 Step
														Verification<span class="menu-arrow"></span></a>
													<ul>
														<li><a href="two-step-verification.html">Cover</a></li>
														<li><a href="two-step-verification-2.html">Illustration</a></li>
														<li><a href="two-step-verification-3.html">Basic</a></li>
													</ul>
												</li>
												<li><a href="lock-screen.html">Lock Screen</a></li>
												<li><a href="error-404.html">404 Error</a></li>
												<li><a href="error-500.html">500 Error</a></li>
											</ul>
										</li>
										<li class="submenu">
											<a href="#">
												<span>UI Interface</span>
												<span class="menu-arrow"></span>
											</a>
											<ul>
												<li class="submenu">
													<a href="javascript:void(0);">Base UI<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="ui-alerts.html">Alerts</a></li>
														<li><a href="ui-accordion.html">Accordion</a></li>
														<li><a href="ui-avatar.html">Avatar</a></li>
														<li><a href="ui-badges.html">Badges</a></li>
														<li><a href="ui-breadcrumb.html">Breadcrumb</a></li>
														<li><a href="ui-buttons.html">Buttons</a></li>
														<li><a href="ui-buttons-group.html">Button Group</a></li>
														<li><a href="ui-cards.html">Card</a></li>
														<li><a href="ui-carousel.html">Carousel</a></li>
														<li><a href="ui-collapse.html">Collapse</a></li>
														<li><a href="ui-dropdowns.html">Dropdowns</a></li>
														<li><a href="ui-ratio.html">Ratio</a></li>
														<li><a href="ui-grid.html">Grid</a></li>
														<li><a href="ui-images.html">Images</a></li>
														<li><a href="ui-links.html">Links</a></li>
														<li><a href="ui-list-groups.html">List Groups</a></li>
														<li><a href="ui-modals.html">Modals</a></li>
														<li><a href="ui-offcanvas.html">Offcanvas</a></li>
														<li><a href="ui-pagination.html">Pagination</a></li>
														<li><a href="ui-placeholders.html">Placeholders</a></li>
														<li><a href="ui-popovers.html">Popovers</a></li>
														<li><a href="ui-progress.html">Progress</a></li>
														<li><a href="ui-spinner.html">Spinner</a></li>
														<li><a href="ui-nav-tabs.html">Tabs</a></li>
														<li><a href="ui-toasts.html">Toasts</a></li>
														<li><a href="ui-tooltips.html">Tooltips</a></li>
														<li><a href="ui-typography.html">Typography</a></li>
													</ul>
												</li>
												<li class="submenu">
													<a href="javascript:void(0);"> Advanced UI<span
															class="menu-arrow"></span> </a>
													<ul>
														<li><a href="ui-dragula.html">Dragula</a></li>
														<li><a href="ui-clipboard.html">Clipboard</a></li>
														<li><a href="ui-sweetalerts.html">Sweet Alerts</a></li>
														<li><a href="ui-lightbox.html">Lightbox</a></li>
														<li><a href="ui-scrollbar.html">Scrollbar</a></li>
													</ul>
												</li>
												<li class="submenu">
													<a href="javascript:void(0);">Forms<span class="menu-arrow"></span>
													</a>
													<ul>
														<li class="submenu submenu-two">
															<a href="javascript:void(0);">Form Elements<span
																	class="menu-arrow inside-submenu"></span></a>
															<ul>
																<li><a href="form-basic-inputs.html">Basic Inputs</a>
																</li>
																<li><a href="form-checkbox-radios.html">Checkbox &
																		Radios</a></li>
																<li><a href="form-input-groups.html">Input Groups</a>
																</li>
																<li><a href="form-grid-gutters.html">Grid & Gutters</a>
																</li>
																<li><a href="form-select.html">Form Select</a></li>
																<li><a href="form-mask.html">Input Masks</a></li>
																<li><a href="form-fileupload.html">File Uploads</a></li>
															</ul>
														</li>
														<li class="submenu submenu-two">
															<a href="javascript:void(0);">Layouts<span
																	class="menu-arrow inside-submenu"></span></a>
															<ul>
																<li><a href="form-horizontal.html">Horizontal Form</a>
																</li>
																<li><a href="form-vertical.html">Vertical Form</a></li>
																<li><a href="form-floating-labels.html">Floating
																		Labels</a></li>
															</ul>
														</li>
														<li><a href="form-validation.html">Form Validation</a></li>
														<li><a href="form-select2.html">Select2</a></li>
														<li><a href="form-wizard.html">Form Wizard</a></li>
														<li><a href="form-pickers.html">Form Picker</a></li>
													</ul>
												</li>
												<li class="submenu">
													<a href="javascript:void(0);">Tables<span
															class="menu-arrow"></span></a>
													<ul>
														<li><a href="tables-basic.html">Basic Tables </a></li>
														<li><a href="data-tables.html">Data Table </a></li>
													</ul>
												</li>
												<li class="submenu">
													<a href="javascript:void(0);">Charts<span class="menu-arrow"></span>
													</a>
													<ul>
														<li><a href="chart-apex.html">Apex Charts</a></li>
														<li><a href="chart-c3.html">Chart C3</a></li>
														<li><a href="chart-js.html">Chart Js</a></li>
														<li><a href="chart-morris.html">Morris Charts</a></li>
														<li><a href="chart-flot.html">Flot Charts</a></li>
													</ul>
												</li>
												<li class="submenu">
													<a href="javascript:void(0);">Icons<span class="menu-arrow"></span>
													</a>
													<ul>
														<li><a href="icon-fontawesome.html">Fontawesome Icons</a></li>
														<li><a href="icon-tabler.html">Tabler Icons</a></li>
														<li><a href="icon-bootstrap.html">Bootstrap Icons</a></li>
														<li><a href="icon-remix.html">Remix Icons</a></li>
														<li><a href="icon-feather.html">Feather Icons</a></li>
														<li><a href="icon-ionic.html">Ionic Icons</a></li>
														<li><a href="icon-material.html">Material Icons</a></li>
														<li><a href="icon-pe7.html">Pe7 Icons</a></li>
														<li><a href="icon-simpleline.html">Simpleline Icons</a></li>
														<li><a href="icon-themify.html">Themify Icons</a></li>
														<li><a href="icon-weather.html">Weather Icons</a></li>
														<li><a href="icon-typicon.html">Typicon Icons</a></li>
														<li><a href="icon-flag.html">Flag Icons</a></li>
													</ul>
												</li>
											</ul>
										</li>
										<li><a href="https://HrOrbit.co.in/demo/documentation/html">Documentation</a>
										</li>
										<li><a href="#">Change Log</a></li>
										<li class="submenu">
											<a href="javascript:void(0);"><span>Multi Level</span><span
													class="menu-arrow"></span></a>
											<ul>
												<li><a href="javascript:void(0);">Multilevel 1</a></li>
												<li class="submenu submenu-two">
													<a href="javascript:void(0);">Multilevel 2<span
															class="menu-arrow inside-submenu"></span></a>
													<ul>
														<li><a href="javascript:void(0);">Multilevel 2.1</a></li>
														<li class="submenu submenu-two submenu-three">
															<a href="javascript:void(0);">Multilevel 2.2<span
																	class="menu-arrow inside-submenu inside-submenu-two"></span></a>
															<ul>
																<li><a href="javascript:void(0);">Multilevel 2.2.1</a>
																</li>
																<li><a href="javascript:void(0);">Multilevel 2.2.2</a>
																</li>
															</ul>
														</li>
													</ul>
												</li>
												<li><a href="javascript:void(0);">Multilevel 3</a></li>
											</ul>
										</li>
									</ul>
									</li>
									</ul>
								</div>
							</div>
						</div>
						<!-- /Horizontal Single -->

						<div class="d-flex align-items-center">

							<div class="dropdown me-2">
								<a href="#" class="btn btn-menubar" data-bs-toggle="dropdown">
									<i class="ti ti-layout-grid-remove"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<div class="card mb-0 border-0 shadow-none">
										<div class="card-header">
											<h4>Applications</h4>
										</div>
										<div class="card-body">
											<a href="calendar.html" class="d-block pb-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-calendar text-gray-9"></i></span>Calendar
											</a>
											<a href="todo.html" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-subtask text-gray-9"></i></span>To Do
											</a>
											<a href="notes.html" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-notes text-gray-9"></i></span>Notes
											</a>
										
										</div>
									</div>
								</div>
							</div>
							<div class="me-2">
								<a href="chat.html" class="btn btn-menubar position-relative">
									<i class="ti ti-message"></i>
									<span class="msg-status-dot"></span>
								</a>
							</div>
							<div class="me-2">
								<a href="email.html" class="btn btn-menubar">
									<i class="ti ti-mail"></i>
								</a>
							</div>
							<div class="me-2 notification_item">
								<a href="#" class="btn btn-menubar position-relative me-1" id="notification_popup"
									data-bs-toggle="dropdown">
									<i class="ti ti-bell"></i>
									<span class="notification-status-dot"></span>
								</a>
								<div class="dropdown-menu dropdown-menu-end notification-dropdown p-4">
									<div
										class="d-flex align-items-center justify-content-between border-bottom p-0 pb-3 mb-3">
										<h4 class="notification-title">Notifications (2)</h4>
										<div class="d-flex align-items-center">
											<a href="#" class="text-primary fs-15 me-3 lh-1">Mark all as read</a>
											<div class="dropdown">
												<a href="javascript:void(0);" class="bg-white dropdown-toggle"
													data-bs-toggle="dropdown">
													<i class="ti ti-calendar-due me-1"></i>Today
												</a>
												<ul class="dropdown-menu mt-2 p-3">
													<li>
														<a href="javascript:void(0);" class="dropdown-item rounded-1">
															This Week
														</a>
													</li>
													<li>
														<a href="javascript:void(0);" class="dropdown-item rounded-1">
															Last Week
														</a>
													</li>
													<li>
														<a href="javascript:void(0);" class="dropdown-item rounded-1">
															Last Month
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
									<div class="noti-content">
										<div class="d-flex flex-column">
											<div class="border-bottom mb-3 pb-3">
												<a href="activity.html">
													<div class="d-flex">
														<span class="avatar avatar-lg me-2 flex-shrink-0">
															<img src="{{ url('/') }}/backend_assets/img/profiles/avatar-27.jpg" alt="Profile">
														</span>
														<div class="flex-grow-1">
															<p class="mb-1"><span
																	class="text-dark fw-semibold">Shawn</span>
																performance in Math is below the threshold.</p>
															<span>Just Now</span>
														</div>
													</div>
												</a>
											</div>
											
											<div class="border-bottom mb-3 pb-3">
												<a href="activity.html">
													<div class="d-flex">
														<span class="avatar avatar-lg me-2 flex-shrink-0">
															<img src="{{ url('/') }}/backend_assets/img/profiles/avatar-25.jpg" alt="Profile">
														</span>
														<div class="flex-grow-1">
															<p class="mb-1">New student record <span
																	class="text-dark fw-semibold"> George</span> is
																created by <span
																	class="text-dark fw-semibold">Teressa</span></p>
															<span>2 hrs ago</span>
														</div>
													</div>
												</a>
											</div>
										
										</div>
									</div>
									<div class="d-flex p-0">
										<a href="#" class="btn btn-light w-100 me-2">Cancel</a>
										<a href="activity.html" class="btn btn-primary w-100">View All</a>
									</div>
								</div>
							</div>
							<div class="dropdown profile-dropdown">
								<a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center"
									data-bs-toggle="dropdown">
									<span class="avatar avatar-md online">
										<img src="{{ session('admin')->profile_image }}" alt="Img"
											class="img-fluid rounded-circle">
									</span>
								</a>
								<div class="dropdown-menu shadow-none">
									<div class="card mb-0">
										<div class="card-header">
											<div class="d-flex align-items-center">
												<span class="avatar avatar-lg me-2 avatar-rounded">
													<img src="{{ session('admin')->profile_image }}" alt="img">
												</span>
												<div>
													<h5 class="mb-0">{{session('admin')->name}}</h5>
													<p class="fs-12 fw-medium mb-0">{{session('admin')->designation ?? ''}}</p>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
												href="profile.html">
												<i class="ti ti-user-circle me-1"></i>My Profile
											</a>
											<a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
												href="business-settings.html">
												<i class="ti ti-settings me-1"></i>Settings
											</a>

											<a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
												href="profile-settings.html">
												<i class="ti ti-circle-arrow-up me-1"></i>My Account
											</a>
										
										</div>
										<div class="card-footer">
											<a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
												href="{{route('logout')}}">
												<i class="ti ti-login me-2"></i>Logout
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Mobile Menu -->
				<div class="dropdown mobile-user-menu">
					<a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
						aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
					<div class="dropdown-menu dropdown-menu-end">
						<a class="dropdown-item" href="profile.html">My Profile</a>
						<a class="dropdown-item" href="profile-settings.html">Settings</a>
						<a class="dropdown-item" href="login.html">Logout</a>
					</div>
				</div>
				<!-- /Mobile Menu -->

			</div>

		</div>
		<!-- /Header -->

			<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			<div class="sidebar-logo">
				<a href="index.html" class="logo logo-normal">
					<img src="{{ url('/') }}/backend_assets/img/logo.svg" alt="Logo">
				</a>
				<a href="index.html" class="logo-small">
					<img src="{{ url('/') }}/backend_assets/img/logo-small.svg" alt="Logo">
				</a>
				<a href="index.html" class="dark-logo">
					<img src="{{ url('/') }}/backend_assets/img/logo-white.svg" alt="Logo">
				</a>
			</div>
			<!-- /Logo -->
			<div class="modern-profile p-3 pb-0">
				<div class="text-center rounded bg-light p-3 mb-4 user-profile">
					<div class="avatar avatar-lg online mb-3">
						<img src="{{ url('/') }}/backend_assets/img/profiles/avatar-02.jpg" alt="Img" class="img-fluid rounded-circle">
					</div>
					<h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
					<p class="fs-10">System Admin</p>
				</div>
				<div class="sidebar-nav mb-3">
					<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
						role="tablist">
						<li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
					</ul>
				</div>
			</div>
			<div class="sidebar-header p-3 pb-0 pt-2">
				<div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
					<div class="avatar avatar-md onlin">
						<img src="{{ url('/') }}/backend_assets/img/profiles/avatar-02.jpg" alt="Img" class="img-fluid rounded-circle">
					</div>
					<div class="text-start sidebar-profile-info ms-2">
						<h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
						<p class="fs-10">System Admin</p>
					</div>
				</div>
				<div class="input-group input-group-flat d-inline-flex mb-4">
					<span class="input-icon-addon">
						<i class="ti ti-search"></i>
					</span>
					<input type="text" class="form-control" placeholder="Search in HRMS">
					<span class="input-group-text">
						<kbd>CTRL + / </kbd>
					</span>
				</div>
				<div class="d-flex align-items-center justify-content-between menu-item mb-3">
					<div class="me-3">
						<a href="calendar.html" class="btn btn-menubar">
							<i class="ti ti-layout-grid-remove"></i>
						</a>
					</div>
					<div class="me-3">
						<a href="chat.html" class="btn btn-menubar position-relative">
							<i class="ti ti-brand-hipchat"></i>
							<span
								class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
						</a>
					</div>
					<div class="me-3 notification-item">
						<a href="activity.html" class="btn btn-menubar position-relative me-1">
							<i class="ti ti-bell"></i>
							<span class="notification-status-dot"></span>
						</a>
					</div>
					<div class="me-0">
						<a href="email.html" class="btn btn-menubar">
							<i class="ti ti-message"></i>
						</a>
					</div>
				</div>
			</div>
			
			
				<div data-simplebar class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						 @include('modules.common.sidebar')

						{{-- <ul>
							<!-- Dashboard -->
							<li>
								<a href="{{ route('dashboard') }}">
									<i class="ti ti-smart-home"></i>
									<span>Dashboard</span>
								</a>
							</li>

							<!-- Roles -->
							@if(hasPermission('company.roles.view') ||
								hasPermission('company.roles.permissions') ||
								hasPermission('company.roles.manage'))

								<li class="submenu">
									<a href="javascript:void(0);">
										<i class="ti ti-user-star"></i>
										<span>Role</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										@if(hasPermission('company.roles.view'))
											<li><a href="{{ route('role') }}">List</a></li>
										@endif

										@if(hasPermission('company.roles.permissions'))
											<li><a href="{{ route('role_permissions') }}">Permission</a></li>
										@endif

										@if(hasPermission('company.roles.manage'))
											<li><a href="{{ route('role_management') }}">Management</a></li>
										@endif
									</ul>
								</li>
							@endif

							<!-- Employees -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-users"></i>
									<span>Employees</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="{{ route('employee.list') }}">Employee List</a></li>
									<li><a href="{{ route('employee.department') }}">Departments</a></li>
									<li><a href="{{ route('employee.designation') }}">Designations</a></li>
								</ul>
							</li>

							<!-- Attendance & Leave -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-calendar-check"></i>
									<span>Attendance & Leave</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Attendance</a></li>
									<li><a href="#">Leave Requests</a></li>
									<li><a href="#">Holidays</a></li>
									<li><a href="#">Shifts</a></li>
								</ul>
							</li>

							<!-- Payroll -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-wallet"></i>
									<span>Payroll</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Salary</a></li>
									<li><a href="#">Payslips</a></li>
								</ul>
							</li>

							<!-- Projects -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-briefcase"></i>
									<span>Projects</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Project List</a></li>
									<li><a href="#">Tasks</a></li>
									<li><a href="#">Task Board</a></li>
								</ul>
							</li>

							<!-- Recruitment -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-user-plus"></i>
									<span>Recruitment</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Jobs</a></li>
									<li><a href="#">Candidates</a></li>
								</ul>
							</li>

							<!-- Reports -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-chart-bar"></i>
									<span>Reports</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Employee Reports</a></li>
									<li><a href="#">Attendance Reports</a></li>
									<li><a href="#">Leave Reports</a></li>
									<li><a href="#">Payroll Reports</a></li>
								</ul>
							</li>

							<!-- Settings -->
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-settings"></i>
									<span>Settings</span>
									<span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="#">Company Profile</a></li>
									<li><a href="#">Users</a></li>
									<li><a href="#">Roles & Permissions</a></li>
									<li><a href="#">Leave Settings</a></li>
									<li><a href="#">Salary Settings</a></li>
								</ul>
							</li>

						</ul> --}}

					</div>
				</div>


		</div>
		<!-- /Sidebar -->
		<!-- Page Wrapper -->
		<div class="page-wrapper">
		  @yield('content')
			<div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
				<p class="mb-0">2014 - 2026 &copy; HrOrbit.</p>
				<p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Vedvika Team</a></p>
			</div>
		</div>
		<!-- /Page Wrapper -->

	</div>
	<!-- /Main Wrapper -->

	<!-- Bootstrap Core JS -->
	<script src="{{ url('/') }}/backend_assets/js/jquery-3.7.1.min.js"></script>
	<script src="{{ url('/') }}/backend_assets/js/bootstrap.bundle.min.js"></script>
	<!-- Feather Icon JS -->
	<script src="{{ url('/') }}/backend_assets/js/feather.min.js"></script>
	<!-- Slimscroll JS -->
	<script src="{{ url('/') }}/backend_assets/plugins/simplebar/simplebar.min.js"></script>
	<!-- Chart JS -->
	<script src="{{ url('/') }}/backend_assets/plugins/apexchart/apexcharts.min.js"></script>
	<script src="{{ url('/') }}/backend_assets/plugins/apexchart/chart-data.js"></script>
	<!-- Chart JS -->
	<script src="{{ url('/') }}/backend_assets/plugins/chartjs/chart.min.js"></script>
	<script src="{{ url('/') }}/backend_assets/plugins/chartjs/chart-data.js"></script>
	<!-- Summernote JS -->
	<script src="{{ url('/') }}/backend_assets/plugins/quill/quill.min.js"></script>

	<!-- Custom JS -->
	<script src="{{ url('/') }}/backend_assets/js/todo.js"></script>
	<script src="{{ url('/') }}/backend_assets/plugins/flatpickr/flatpickr.min.js"></script>
	<script src="{{ url('/') }}/backend_assets/plugins/tom-select/tom-select.complete.min.js"></script>
	<script src="{{ url('/') }}/backend_assets/plugins/flatpickr/plugins/monthSelect/index.js"></script>
	<script src="{{ url('/') }}/backend_assets/js/script.js"></script>
	<script src="{{ asset('assets/customjs/sweetalert2.all.min.js') }}"></script>
	<script src="{{ asset('backend_assets/js/hrorbit.js') }}"></script>
	<script>
		$(function () {
			const messages = {{ \Illuminate\Support\Js::from([
				'success' => session('success'),
				'error' => session('error'),
				'warning' => session('warning'),
				'info' => session('info')
			]) }};

			Object.entries(messages).forEach(([type, message]) => {
				if (message) HRO.toast(message, type);
			});
		});
	</script>
    @yield('script')
	<script>		
	document.addEventListener('DOMContentLoaded', function () {

		let currentPath = window.location.pathname.replace(/\/+$/, '');

		// Remove existing active classes
		document.querySelectorAll('#sidebar-menu li').forEach(function (li) {
			li.classList.remove('active', 'subdrop');
		});

		document.querySelectorAll('#sidebar-menu a').forEach(function (link) {
			link.classList.remove('active');
		});

		// Check all sidebar links
		document.querySelectorAll('#sidebar-menu a').forEach(function (link) {

			let href = link.getAttribute('href');

			if (!href || href === '#' || href.startsWith('javascript:')) {
				return;
			}

			let linkPath = new URL(href, window.location.origin)
				.pathname.replace(/\/+$/, '');

			if (currentPath === linkPath) {

				// Active current link
				link.classList.add('active');

				// Find parent menu
				let parentLi = link.closest('li');

				while (parentLi) {

					parentLi.classList.add('active');

					// Expand submenu if available
					if (parentLi.classList.contains('submenu')) {

						parentLi.classList.add('subdrop');

						let submenu = parentLi.querySelector(':scope > ul');

						if (submenu) {
							submenu.style.display = 'block';
						}
					}

					// Move to parent submenu
					parentLi = parentLi.parentElement.closest('li.submenu');
				}
			}
		});

	});
	</script>

</body>

</html>