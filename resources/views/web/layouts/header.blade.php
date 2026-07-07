<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<!-- Dynamic Title -->
<title>{!! trim($__env->yieldContent('title')) !!}</title>

<!-- Dynamic Meta Description -->
<meta name="description" content="{!! trim($__env->yieldContent('meta_description')) !!}">

<!-- Canonical URL -->
<!-- @if(View::hasSection('canonical_url'))
    <link rel="canonical" href="{!! trim($__env->yieldContent('canonical_url')) !!}" />
@endif -->

<!-- canonical tag -->
 <link rel="canonical" href="{{ url()->current() }}">
<!-- canonical tag -->



    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets-new/images/logo/favicon.ico') }}">
    
    <!-- CSS Assets -->
    <link rel="stylesheet" href="{{ asset('assets-new/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-new/css/style.css') }}">

   
    <!-- Dynamic + Default OG Tags -->
    <meta property="og:title" content="@yield('og_title')" />
    <meta property="og:description" content="@yield('og_description')" />
    <meta property="og:url" content="@yield('og_url', url()->current())" />
    <meta property="og:image" content="@yield('og_image')" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Airdial BPO Solutions Pvt Ltd"    />

    <!-- Twitter Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('twitter_title')" />
    <meta name="twitter:description" content="@yield('twitter_description')" />
    <meta name="twitter:image" content="@yield('twitter_image')" />


    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NLK2RQNWVQ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-NLK2RQNWVQ');
    </script>


    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Airdial BPO Solutions Pvt. Ltd.",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets-new/images/logo/logo.png') }}",
        "sameAs": [
            "https://www.facebook.com/profile.php?id=61576707247086",
            "https://www.instagram.com/airdialbposolutions/",
            "https://www.youtube.com/@AirdialBPOSolutions",
            "https://www.linkedin.com/company/airdial-bpo-solutions"
        ],
        "contactPoint": [{
            "@type": "ContactPoint",
            "telephone": "9355884426",
            "contactType": "customer service",
            "email": "info@airdial.com"
        }]
    }
    </script>

    <!-- Page-specific head content -->
    @yield('head')

    <style>
        .enquiry-form-modal h2 {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
            font-family: var(--font-monty);
        }
        .enquiry-form-modal {
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
        }
        .enquiry-form-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            overflow: hidden;
        }
        .form-group input, .form-group textarea {
            border: 1px solid #000;
            font-size: 17px;
            color: #000;
        }
        .main-btn {
            background-color: #363d87 !important;
            border: 1px solid;
            border-color: yellow;
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: all .3s;
        }
        .main-btn:hover {
            background: blue;
            color: #fcc101;
            border: 1px solid var(--blue-color);
        }
        .form-group {
            margin-bottom: 2px !important;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group textarea {
            height: 100px;
        }
        .close-form {
            position: absolute;
            right: 0 !important;
            top: -6px !important;
            font-size: 44px;
            cursor: pointer;
            color: #fff !important;
            background: var(--gradient-bg);
            padding: 10px 15px;
            font-weight: 700;
            font-size: 2.5rem;
            border-radius: 5px;
        }
        .swiper-slide {
            transition: transform 0.3s ease;
            transform-origin: center;
        }
        .swiper-slide:hover {
            z-index: 10;
        }


.contact-info .phone i.fa-phone {
    color: #28a745; /* green for phone */
}

.contact-info .email i.fa-envelope {
    color: #007bff; /* blue for email */
}

/* Optional: text bold */
.contact-info .phone span,
.contact-info .email span {
    font-weight: 600;
    color: #000; /* black text */
}

/* Optional: spacing between icon and text */
.contact-info .phone i,
.contact-info .email i {
    margin-right: 6px;
}







    </style>
</head>

<body>
    <!-- Preloader (commented out) -->
    <!-- <div class="loading">...</div> -->
    <!-- <div id="preloader"></div> -->

    <!-- Header area -->
    <header class="header-area">
        <div class="container header__container">
            @if (request()->is('/'))
            <ul>
                <div class="enquiry-form-modal">
                    <div class="enquiry-form-content">
                        <span class="close-form">&times;</span>
                        <h2>Enquiry Form</h2>
                        <form id="enquiryForm" method="post" action="{{ route('handleEnquiryForm') }}">
                            @csrf
                            <div class="form-group">
                                <input type="text" id="name" name="name" placeholder="Name" required>
                                <span id="enquiryFormNameError" class="text-danger removeErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="email" id="email" name="email" placeholder="Email Id" required>
                                <span id="enquiryFormEmailError" class="text-danger removeErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="tel" id="phone" name="phone" placeholder="Enter Number" required>
                                <span id="enquiryFormPhoneError" class="text-danger removeErr"></span>
                            </div>
                            <div class="form-group">
                                <textarea id="message" name="message" placeholder="Write Your Query" required></textarea>
                                <span id="enquiryFormMessageError" class="text-danger removeErr"></span>
                            </div>
                            <div id="enquiryFormMessage"></div>
                            <button id="enquiryFormBtn" type="submit" class="main-btn">Submit</button>
                        </form>
                    </div>
                </div>
            </ul>
            @endif
            
            <div class="header__main">
                <a href="{{ url('/') }}" class="align-items-center d-flex gap-1 logo">
                    <img src="{{ asset('assets-new/images/logo/logo.png') }}" alt="Airdial BPO Solutions Logo">
                </a>

                <div class="main-menu">
                    <nav>
                        <ul>
                            <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="{{ url('/') }}">Home</a></li>
                            @php
                                $allmenus = App\Models\Menu::where('id', '!=', 8)->get();
                            @endphp
                            
                            @foreach($allmenus as $menu)
                                @if($menu->sub_menu == 1)
                                    <li class="has-megamenu {{ request()->is($menu->slug) || request()->is($menu->slug.'/*') ? 'active' : '' }}">
                                        <a href="@if($menu->slug == 'aboutus') {{ url($menu->slug) }} @else javascript:void(0) @endif">
                                            {{ $menu->title }} <i class="fa-solid fa-angle-down"></i>
                                        </a>
                                        @php
                                            $subMenus = App\Models\Page::select('title', 'id', 'slug')->where('menu_id', $menu->id)->get();
                                        @endphp
                                        <ul class="sub-menu mega-menu menu-image">
                                            <li>
                                                <div class="row w-100">
                                                    @foreach($subMenus as $subMenu)
                                                    <div class="col-md-4">
                                                        <a href="{{ url($subMenu->slug) }}" class="mega-menu-a">{{ $subMenu->title }}</a>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <li class="{{ request()->is($menu->slug) ? 'active' : '' }}">
                                        <a href="{{ url($menu->slug) }}">{{ $menu->title }}</a>
                                    </li>
                                @endif
                            @endforeach
                            <li class=""><a href="{{ url('blogs') }}">Blog</a></li>
                            <li><a href="{{ url('contact-us') }}" id="only-mobile">CONTACT US</a></li>
                        </ul>
                    </nav>
                </div>

                <!-- <div class="align-items-center d-lg-inline-flex d-none">
                    <a href="{{ url('contact-us') }}" class="btn-one">Contact us <i class="fa-regular fa-arrow-right-long"></i></a>
                </div> -->

    <div class="align-items-center d-lg-inline-flex d-none gap-3">
    
    <!-- Contact Button -->
    <a href="{{ url('contact-us') }}" class="btn-one px-3 py-2">
        Contact us <i class="fa-regular fa-arrow-right-long"></i>
    </a>

    <!-- Contact Info -->
   <div class="contact-info">
    <div class="phone">
        <i class="fa-solid fa-phone"></i>
        <span>+91 9355884424</span>
    </div>
    <div class="email">
        <i class="fa-solid fa-envelope"></i>
        <span>enquiry@airdial.in</span>
    </div>
</div>


</div>

                
                <div class="bars d-block d-lg-none">
                    <i id="openButton" class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar area -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
        <div class="sidebar__overlay"></div>
        <a href="{{ url('/') }}" class="logo mb-40">
            <img src="{{ asset('assets-new/images/logo/logo.png') }}" alt="Airdial Logo" class="sidebar-logo">
        </a>
        <div class="mobile-menu overflow-hidden"></div>
        <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>