
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
  <head>
    <meta charset="utf-8">
    <title>@yield('title')</title>

    <!-- SEO Meta Tags -->
    <meta name="title" content="Software Lab">
    <meta name="description" content="">
    <meta name="keywords" content="bootstrap, business, creative agency, mobile app showcase, saas, fintech, finance, online courses, software, medical, conference landing, services, e-commerce, shopping cart, multipurpose, shop, ui kit, marketing, seo, landing, blog, portfolio, html5, css3, javascript, gallery, slider, touch, creative">
    <meta name="author" content="Createx Studio">

	  <!-- Newly Added Stylesheet-->
	  <!-- Favicon and Touch Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3" />

  

    <!-- Favicons -->
    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/features/" />
    <link rel="apple-touch-icon" href="/docs/5.3/assets/img/favicons/apple-touch-icon.png" sizes="180x180" />
    <link rel="icon" href="/storage/{{$settings['logo']}}" sizes="32x32" type="image/png" />
    <link rel="icon" href="/storage/{{$settings['logo']}}" sizes="16x16" type="image/png" />
    
    <link rel="mask-icon" href="/docs/5.3/assets/img/favicons/safari-pinned-tab.svg" color="#712cf9" />
    <link rel="icon" href="/storage/{{$settings['logo']}}" />
	  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/fontawesome.min.css" integrity="sha512-B46MVOJpI6RBsdcU307elYeStF2JKT87SsHZfRSkjVi4/iZ3912zXi45X5/CBr/GbCyLx6M1GQtTKYRd52Jxgw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"
      integrity="sha512-6sSYJqDreZRZGkJ3b+YfdhB3MzmuP9R7X1QZ6g5aIXhRvR1Y/N/P47jmnkENm7YL3oqsmI6AK+V6AD99uWDnIw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="apple-touch-icon" sizes="180x180" href="https://itdemo.emperorofeducation.com/assets/favicon/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="/storage/{{$settings['logo']}}" />
	  <!-- Newly Added end -->
	  
	  
	  
	 <!-- Bootstrap Slider -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
	 
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/fontawesome.min.css" />
	  
	  <!-- Favicon and Touch Icons -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
      
	  
    <!-- Viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon and Touch Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon/favicon-16x16.png">
	  
    <!-- <link rel="manifest" href="/assets/favicon/site.webmanifest"> -->
    <link rel="mask-icon" href="/assets/favicon/safari-pinned-tab.svg" color="#6366f1">
    <link rel="shortcut icon" href="/assets/favicon/favicon.ico">
    <meta name="msapplication-TileColor" content="#080032">
    <meta name="msapplication-config" content="/assets/favicon/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">

    <!-- Vendor Styles -->
    <link rel="stylesheet" media="screen" href="/assets/vendor/boxicons/css/boxicons.min.css">
    <link rel="stylesheet" media="screen" href="/assets/vendor/swiper/swiper-bundle.min.css">

    <!-- Main Theme Styles + Bootstrap -->
    <link rel="stylesheet" media="screen" href="/assets/css/theme.min.css">
    <link rel="stylesheet" media="screen" href="/assets/css/custom.css">
	  
	  <link rel="stylesheet" media="screen" href="/assets/css/servicespage.css">

    <!-- canonical tag -->
     <link rel="canonical" href="{{ url()->current() }}">
    <!-- canonical tag -->

    <!-- Page loading styles -->
    <style>
      .page-loading {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        -webkit-transition: all .4s .2s ease-in-out;
        transition: all .4s .2s ease-in-out;
        background-color: #fff;
        opacity: 0;
        visibility: hidden;
        z-index: 9999;
      }
      [data-bs-theme="dark"] .page-loading {
        background-color: #0b0f19;
      }
      .page-loading.active {
        opacity: 1;
        visibility: visible;
      }
      .page-loading-inner {
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        text-align: center;
        -webkit-transform: translateY(-50%);
        transform: translateY(-50%);
        -webkit-transition: opacity .2s ease-in-out;
        transition: opacity .2s ease-in-out;
        opacity: 0;
      }
      .page-loading.active > .page-loading-inner {
        opacity: 1;
      }
      .page-loading-inner > span {
        display: block;
        font-size: 1rem;
        font-weight: normal;
        color: #9397ad;
      }
      [data-bs-theme="dark"] .page-loading-inner > span {
        color: #fff;
        opacity: .6;
      }
      .page-spinner {
        display: inline-block;
        width: 2.75rem;
        height: 2.75rem;
        margin-bottom: .75rem;
        vertical-align: text-bottom;
        border: .15em solid #b4b7c9;
        border-right-color: transparent;
        border-radius: 50%;
        -webkit-animation: spinner .75s linear infinite;
        animation: spinner .75s linear infinite;
      }
      [data-bs-theme="dark"] .page-spinner {
        border-color: rgba(255,255,255,.4);
        border-right-color: transparent;
      }
      @-webkit-keyframes spinner {
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }
      @keyframes spinner {
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }
    </style>
    
    <!-- Page custom styles -->
    <style>

      /* Spin animation */
      @-webkit-keyframes hero-spin {
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }
      @keyframes hero-spin {
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }
      .hero-animation-spin {
        -webkit-animation: hero-spin 30s linear infinite;
        animation: hero-spin 30s linear infinite;
      }

      /* Fade animation */
      @-webkit-keyframes hero-fade {
        0%, 100% { opacity: 0 }
        50% { opacity: 1 }
      }
      @keyframes hero-fade {
        0%, 100% { opacity: 0 }
        50% { opacity: 1 }
      }
      .hero-animation-fade {
        -webkit-animation: hero-fade 4s ease-in infinite;
        animation: hero-fade 4s ease-in infinite;
      }
      .hero-animation-delay-1,
      .hero-animation-delay-2,
      .hero-animation-delay-3 {
        opacity: 0;
      }
      .hero-animation-delay-1 { animation-delay: .75s; }
      .hero-animation-delay-2 { animation-delay: 1.5s; }
      .hero-animation-delay-3 { animation-delay: 2s; }
    </style>
	<!-- Custom CSS for styling -->
	  
 <!-- Industries That We Work With -->
<style>
  .icon {
    font-size: 30px;
    color: #4044ee;/* Icon color */
  }
  .industry-title, .company-title {
    margin-top: 10px;
    font-weight: 500;
  }
  .carousel-item {
    padding: 20px 0;
  }
  .grid-col {
    text-align: center;
    padding: 20px 10px;
  }
</style>

    <!-- Page loading scripts -->
    <script>
      (function () {
        window.onload = function () {
          const preloader = document.querySelector('.page-loading');
          preloader.classList.remove('active');
          setTimeout(function () {
            preloader.remove();
          }, 1000);
        };
      })();
    </script>

   
  </head>


  <!-- Body -->
  <body>
    


    <!-- Page loading spinner -->
    <div class="page-loading active">
      <div class="page-loading-inner">
        <div class="page-spinner"></div><span>Loading...</span>
      </div>
    </div>


    <!-- Page wrapper for sticky footer -->
    <!-- Wraps everything except footer to push footer to the bottom of the page if there is little content -->
    <main class="page-wrapper">


      <!-- Navbar -->
      <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page -->
      <header class="header navbar navbar-expand-lg navbar-dark position-absolute navbar-sticky">
        <div class="container px-3">
          <a href="/" class="navbar-brand pe-3">
            <img src="/storage/{{$settings['logo']}}" width="67" alt="Softwarelab">
            {{$settings['brand_name']}}
          </a>
          <div id="navbarNav" class="offcanvas offcanvas-end bg-white">
            <div class="offcanvas-header border-bottom border-light">
              <h5 class="offcanvas-title text-black">Menu</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
				<ul class="navbar-nav me-auto mb-2 mb-lg-0 justify-content-center">
					<li class="nav-item">
						<a href="/" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
					</li>  
					<li class="nav-item">
						<a href="/about" class="nav-link {{ Request::is('about') ? 'active' : '' }}">About</a>
					</li>
					<li class="nav-item dropdown">
						<a href="#" class="nav-link dropdown-toggle {{ Request::is('web-development', 'mobile-app-development', 'ui-ux-development', 'services') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-current="page">Services</a>
						<div class="dropdown-menu dropdown-menu-dark p-0">
							<div class="d-lg-flex">
								<!-- <div class="mega-dropdown-column d-lg-flex d-none justify-content-center align-items-center rounded-3 rounded-end-0 px-0" style="margin: -1px; background-color: #f3f6ff;">
									<img src="/assets/img/landings.jpg" alt="Landings">
								</div> -->
								<div class="mega-dropdown-column pt-lg-3 pb-lg-4" style="--si-mega-dropdown-column-width: 15rem;">
									<ul class="list-unstyled mb-0 bgcolor-black">
										<li><a href="/web-development" class="dropdown-item {{ Request::is('web-development') ? 'active' : '' }}">Web Development</a></li>
										<li><a href="/mobile-app-development" class="dropdown-item {{ Request::is('mobile-app-development') ? 'active' : '' }}">Mobile App Development</a></li>
										<li><a href="/ui-ux-development" class="dropdown-item {{ Request::is('ui-ux-development') ? 'active' : '' }}">UI/UX Development</a></li>
										<li><a href="#" class="dropdown-item">Custom Software Development</a></li>
										<li><a href="e-commerce" class="dropdown-item">Ecommerce Development</a></li>
										<li><a href="saas" class="dropdown-item">SaaS Development</a></li>
										<li><a href="/services" class="dropdown-item {{ Request::is('services') ? 'active' : '' }}"><span class="badge bg-success ms-2">View All Services</span></a></li>
									</ul>
								</div>
								<div class="mega-dropdown-column pt-lg-3 pb-lg-4">
									<ul class="list-unstyled mb-0 bgcolor-black">
										<li><a href="laravel" class="dropdown-item">Laravel</a></li>
										<li><a href="/wordpress" class="dropdown-item {{ Request::is('wordpress') ? 'active' : '' }}">Wordpress</a></li>
										<li><a href="php" class="dropdown-item">PHP</a></li>
										<li><a href="reactjs" class="dropdown-item">React JS</a></li>
										<li><a href="nodejs" class="dropdown-item">Node JS</a></li>
										<li><a href="android" class="dropdown-item">Android</a></li>
										<li><a href="ios" class="dropdown-item">IOS</a></li>
										<li><a href="hybridapps" class="dropdown-item">Hybrid Apps</a></li>
									</ul>
								</div>
							</div>
						</div>
					</li>
					<li class="nav-item dropdown">
						<a href="#" class="nav-link dropdown-toggle {{ Request::is('e-commerce', 'healthcare', 'automotive', 'travel', 'education', 'food', 'fashion', 'entertainment') ? 'active' : '' }}" data-bs-toggle="dropdown">Industry</a>
						<ul class="dropdown-menu dropdown-menu-dark bgcolor-black">
							<li><a href="/e-commerce" class="dropdown-item {{ Request::is('e-commerce') ? 'active' : '' }}">E-Commerce</a></li>
							<li><a href="/healthcare" class="dropdown-item {{ Request::is('healthcare') ? 'active' : '' }}">Healthcare</a></li>
							<li><a href="/automotive" class="dropdown-item {{ Request::is('automotive') ? 'active' : '' }}">Automotive</a></li>
							<li><a href="/travel" class="dropdown-item {{ Request::is('travel') ? 'active' : '' }}">Travel</a></li>
							<li><a href="/education" class="dropdown-item {{ Request::is('education') ? 'active' : '' }}">Education</a></li>
							<li><a href="/manufacturing" class="dropdown-item">Manufacturing</a></li>
							<li><a href="/food" class="dropdown-item {{ Request::is('food') ? 'active' : '' }}">Food</a></li>
							<li><a href="/fashion" class="dropdown-item {{ Request::is('fashion') ? 'active' : '' }}">Fashion</a></li>
							<li><a href="/entertainment" class="dropdown-item {{ Request::is('entertainment') ? 'active' : '' }}">Entertainment & Media</a></li>
						</ul>
					</li>
					<!-- <li class="nav-item">
						<a href="/blogs" class="nav-link {{ Request::is('blogs') ? 'active' : '' }}">Blog</a>
					</li> -->
					<li class="nav-item d-lg-none d-md-block">
						<a href="/contact" class="nav-link ">Contact Us</a>
					</li>
				</ul>
			</div>
      
          </div>

          <button type="button" class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <a href="/contact" class="btn btn-primary btn-sm fs-sm rounded d-none d-lg-inline-flex" target="_blank" rel="noopener">
            &nbsp;Contact Us
          </a>
        </div>
      </header>