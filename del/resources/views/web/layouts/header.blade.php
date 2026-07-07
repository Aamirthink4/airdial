<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoftwareLab</title>
    <!-- Favicon img -->
    <link rel="shortcut icon" href="assets-new/images/logo/logo.png">
    <!-- Bootstarp min css -->
    <link rel="stylesheet" href="assets-new/css/bootstrap.min.css">
    <!-- Mean menu css -->
    <link rel="stylesheet" href="assets-new/css/meanmenu.css">
    <!-- All min css -->
    <link rel="stylesheet" href="assets-new/css/all.min.css">
    <!-- Swiper bundle min css -->
    <link rel="stylesheet" href="assets-new/css/swiper-bundle.min.css">
    <!-- Magnigic popup css -->
    <link rel="stylesheet" href="assets-new/css/magnific-popup.css">
    <!-- Animate css -->
    <link rel="stylesheet" href="assets-new/css/animate.css">
    <!-- Nice select css -->
    <link rel="stylesheet" href="assets-new/css/nice-select.css">
    <!-- Style css -->
    <link rel="stylesheet" href="assets-new/css/style.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
</head>

<body>

    <!-- Preloader area start -->
    <!-- <div class="loading">
        <span class="text-capitalize">S</span>
        <span>o</span>
        <span>f</span>
        <span>t</span>
        <span>w</span>
        <span>a</span>
        <span>r</span>
        <span>e</span>
        <span>L</span>
        <span>a</span>
        <span>b</span>
    </div>
    <div id="preloader">
    </div> -->
    <!-- Preloader area end -->


    <!-- Header area start here -->
    <header class="header-area">
        <div class="container header__container">
            <div class="header__main">
                <a href="/" class="align-items-center d-flex gap-1 logo">
                    <img src="assets-new/images/logo/logo.png" alt="logo">
                    <h3 class="logo-name">Software<span>Lab</span></h3>
                </a>
                <div class="main-menu">
                    <nav>
                        <ul>
                            <li class=""><a href="/">Home</a></li>
                            @php 
                                $allmenus = App\Models\Menu::all();

                            @endphp
                            @foreach($allmenus as $menu)
                                @if($menu->sub_menu == 1)
                                    <li class="has-megamenu">
                                        <a href="@if($menu->slug == 'aboutus') {{ $menu->slug }} @else javascript:void(0) @endif">{{ $menu->title }} <i class="fa-solid fa-angle-down"></i></a>
                                        @php
                                            $subMenus = App\Models\Page::select('title', 'id', 'slug')->where('menu_id', $menu->id)->get();
                                        @endphp
                                        <!-- <ul class="sub-menu">
                                            @foreach($subMenus as $subMenu)
                                                <li><a href="{{ $subMenu->slug }}">{{ $subMenu->title }}</a></li>
                                            @endforeach
                                        </ul> -->
                                        <ul class="sub-menu mega-menu menu-image">
                                            <li>
                                                <div class="row w-100">
                                                @foreach($subMenus as $subMenu)
                                                    <div class="col-md-4">
                                                        <a href="{{ $subMenu->slug }}" class="mega-menu-a">{{ $subMenu->title }}</a>
                                                    </div>
                                                    @endforeach
                                                </div>  
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <li><a href="{{ $menu->slug }}">{{ $menu->title }}</a></li>
                                @endif
                            @endforeach


                            <!-- <li>
                                <a href="#0" >Services <i class="fa-solid fa-angle-down"></i></a>
                                <ul class="sub-menu">
                                    <li>
                                        <a href="service-detail">Software Development</a>
                                    </li>
                                    <li>
                                        <a href="service-detail">App Development</a>
                                    </li>
                                    <li>
                                        <a href="service-detail">Support & Maintenance</a>
                                    </li>
                                    <li>
                                        <a href="service-detail">Software QA & Testing</a>
                                    </li>
                                   
                                </ul>
                            </li>
                            <li>
                                <a href="javascript:void(0)" >Industry <i class="fa-solid fa-angle-down"></i></a>
                                <ul class="sub-menu">
                                    <li>
                                        <a href="industry-detail">Entertainment & Media</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">Travel</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">Automotive</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">Education</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">Manufacturing</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">Fashion</a>
                                    </li>
                                    <li>
                                        <a href="industry-detail">E-Commerce</a>
                                    </li>
                                    
                                    <li>
                                        <a href="industry-detail">Healthcare</a>
                                    </li>
                                   
                                   
                                </ul>
                            </li> 
                          
                            <li><a href="contactus">Contact</a></li>-->
                           
                        </ul>
                    </nav>
                </div>
                <!-- <div class="d-none d-lg-inline-block"> -->
                <div class="align-items-center d-lg-inline-flex d-none">
                    <a href="contactus" class="btn-one">Contact us <i
                            class="fa-regular fa-arrow-right-long"></i></a>
                </div>
                <div class="bars d-block d-lg-none">
                    <i id="openButton" class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </header>
    <!-- Header area end here -->

    <!-- Sidebar area start here -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
        <div class="sidebar__overlay"></div>
        <a href="index-2.html" class="logo mb-40">
            <img src="assets-new/images/logo/logo.png" alt="logo">
        </a>
     
        <div class="mobile-menu overflow-hidden"></div>
       
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <!-- Sidebar area end here -->
