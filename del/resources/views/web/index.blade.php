@extends('web.layouts.main')
@section('content')
@section('title', 'Home Page')


<main>
    <!-- Banner area start here -->
    <section class="banner-area">
        <div class="banner__line">
            <img class="sway__animation" src="assets-new/images/banner/banner-line.png" alt="shape">
        </div>
        <div class="swiper banner__slider">
            <div class="swiper-wrapper">
                
            @if($sliders)
            @foreach($sliders as $slider)
                <div class="swiper-slide">

                    <div class="banner__shape-left3 wow slideInLeft">
                        <img class="sway__animation" src="assets-new/images/banner/banner-shape-left.png" alt="shape">
                    </div>
                    <div class="banner__shape-right2" data-animation="slideInRight" data-duration="3s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-line.png" alt="shape">
                    </div>
                    <div class="banner__shape-right1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-new.png" alt="shape">
                    </div>
                    <div class="banner__right-line1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".9s">
                        <img src="assets-new/images/banner/banner-right-line1.png" alt="shape">
                    </div>
                    <div class="banner__right-line2" data-animation="slideInRight" data-duration="2s"
                        data-delay=".7s">
                        <img src="assets-new/images/banner/banner-right-line2.png" alt="shape">
                    </div>
                    <div class="banner__right-line3" data-animation="slideInRight" data-duration="2s"
                        data-delay=".5s">
                        <img src="assets-new/images/banner/banner-right-line3.png" alt="shape">
                    </div>
                    <div class="banner__right-line4" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-right-line4.png" alt="shape">
                    </div>
                    <div class="slide-bg" data-background="{{$slider->image}}"></div>
                    <div class="container">
                        <div class="banner__content">
                            <h4 data-animation="slideInRight" data-duration="2s" data-delay=".3s"
                                class="text-white mb-15">
                                <svg class="me-1" width="40" height="16" viewBox="0 0 40 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.5" y="0.500183" width="25.6667" height="15" rx="7.5"
                                        stroke="white" />
                                    <rect x="13.3334" y="0.000183105" width="26.6667" height="16" rx="8"
                                        fill="white" />
                                </svg>
                                Welcome to SoftwareLab
                            </h4>
                            <h1 data-animation="slideInRight" data-duration="2s" data-delay=".5s"
                                class="text-white">{{$slider->heading}}</h1>
                            <p data-animation="slideInRight" data-duration="2s" data-delay=".7s" class="mt-15">
                            {!! $slider->content !!}
                            </p>
                            <a data-animation="slideInRight" data-duration="2s" data-delay=".9s" href="contactus"
                                class="btn-one mt-30">Contact Us <i class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
@endif
            <!--                 
                <div class="swiper-slide">

                    <div class="banner__shape-left3 wow slideInLeft">
                        <img class="sway__animation" src="assets-new/images/banner/banner-shape-left.png" alt="shape">
                    </div>
                    <div class="banner__shape-right2" data-animation="slideInRight" data-duration="3s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-line.png" alt="shape">
                    </div>
                    <div class="banner__shape-right1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-new.png" alt="shape">
                    </div>
                    <div class="banner__right-line1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".9s">
                        <img src="assets-new/images/banner/banner-right-line1.png" alt="shape">
                    </div>
                    <div class="banner__right-line2" data-animation="slideInRight" data-duration="2s"
                        data-delay=".7s">
                        <img src="assets-new/images/banner/banner-right-line2.png" alt="shape">
                    </div>
                    <div class="banner__right-line3" data-animation="slideInRight" data-duration="2s"
                        data-delay=".5s">
                        <img src="assets-new/images/banner/banner-right-line3.png" alt="shape">
                    </div>
                    <div class="banner__right-line4" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-right-line4.png" alt="shape">
                    </div>
                    <div class="slide-bg" data-background="assets-new/images/banner/banner-image2.jpg"></div>
                    <div class="container">
                        <div class="banner__content">
                            <h4 data-animation="slideInRight" data-duration="2s" data-delay=".3s"
                                class="text-white mb-15">
                                <svg class="me-1" width="40" height="16" viewBox="0 0 40 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.5" y="0.500183" width="25.6667" height="15" rx="7.5"
                                        stroke="white" />
                                    <rect x="13.3334" y="0.000183105" width="26.6667" height="16" rx="8"
                                        fill="white" />
                                </svg>
                                Welcome to SoftwareLab
                            </h4>
                            <h1 data-animation="slideInRight" data-duration="2s" data-delay=".5s"
                                class="text-white">
                                Empowering Modern Businesses with Innovative Software Solutions.
                            </h1>
                            <p data-animation="slideInRight" data-duration="2s" data-delay=".7s" class="mt-15">
                                Consectetur adipiscing
                                elit
                                aenean scelerisque at augue vitae consequat
                                <br>
                                quisque eget congue
                                velit
                                in cursus leo sed
                                sodales est eget turpis.
                            </p>
                            <a data-animation="slideInRight" data-duration="2s" data-delay=".9s" href="contactus"
                                class="btn-one mt-30">Contact Us <i class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">

                    <div class="banner__shape-left3 wow slideInLeft">
                        <img class="sway__animation" src="assets-new/images/banner/banner-shape-left.png" alt="shape">
                    </div>
                    <div class="banner__shape-right2" data-animation="slideInRight" data-duration="3s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-line.png" alt="shape">
                    </div>
                    <div class="banner__shape-right1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-shape-right-new.png" alt="shape">
                    </div>
                    <div class="banner__right-line1" data-animation="slideInRight" data-duration="2s"
                        data-delay=".9s">
                        <img src="assets-new/images/banner/banner-right-line1.png" alt="shape">
                    </div>
                    <div class="banner__right-line2" data-animation="slideInRight" data-duration="2s"
                        data-delay=".7s">
                        <img src="assets-new/images/banner/banner-right-line2.png" alt="shape">
                    </div>
                    <div class="banner__right-line3" data-animation="slideInRight" data-duration="2s"
                        data-delay=".5s">
                        <img src="assets-new/images/banner/banner-right-line3.png" alt="shape">
                    </div>
                    <div class="banner__right-line4" data-animation="slideInRight" data-duration="2s"
                        data-delay=".3s">
                        <img src="assets-new/images/banner/banner-right-line4.png" alt="shape">
                    </div>
                    <div class="slide-bg" data-background="assets-new/images/banner/banner-image3.jpg"></div>
                    <div class="container">
                        <div class="banner__content">
                            <h4 data-animation="slideInRight" data-duration="2s" data-delay=".3s"
                                class="text-white mb-15">
                                <svg class="me-1" width="40" height="16" viewBox="0 0 40 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.5" y="0.500183" width="25.6667" height="15" rx="7.5"
                                        stroke="white" />
                                    <rect x="13.3334" y="0.000183105" width="26.6667" height="16" rx="8"
                                        fill="white" />
                                </svg>
                                Welcome to SoftwareLab
                            </h4>
                            <h1 data-animation="slideInRight" data-duration="2s" data-delay=".5s"
                                class="text-white">
                                Empowering Modern Businesses with Innovative Software Solutions.
                            </h1>
                            <p data-animation="slideInRight" data-duration="2s" data-delay=".7s" class="mt-15">
                                Consectetur adipiscing
                                elit
                                aenean scelerisque at augue vitae consequat
                                <br>
                                quisque eget congue
                                velit
                                in cursus leo sed
                                sodales est eget turpis.
                            </p>
                            <a data-animation="slideInRight" data-duration="2s" data-delay=".9s" href="contactus"
                                class="btn-one mt-30">Contact Us <i class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
        <div class="banner__dot-wrp">
            <div class="dot-light banner__dot"></div>
        </div>
    </section>
    <!-- Banner area end here -->

    <!-- Service area start here -->
    <section class="service-area pt-50 pb-50">
        <div class="service__shape wow slideInRight">
            <img class="sway_Y__animation" src="assets-new/images/shape/service-bg-shape.png" alt="shape">
        </div>
        <div class="container">
            <div class="d-flex flex-wrap gap-4 align-items-center justify-content-between mb-40">
                <div class="section-header">
                    <h5 class="wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                        What We OFFER
                    </h5>
                    <h2 class="wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">Сustom Software Solutions</h2>
                </div>
                <a href="services" class="btn-one wow fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">View All
                    Services <i class="fa-regular fa-arrow-right-long"></i></a>
            </div>
            <div class="row g-4">
               @if($СustomSolutions)
               @foreach($СustomSolutions as $custom)
                <div class="col-lg-4 col-md-6 wow bounceInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
                    <div class="service__item">
                        <div class="service-shape">
                            <img src="assets-new/images/shape/service-item-shape.png" alt="shape">
                        </div>

                        <div class="service__icon">
                            <img src="{{$custom->image}}" alt="icon">
                        </div>
                        <h4><a href="javascript:void(0)">{{$custom->heading}}</a></h4>
                        <p>{{$custom->content}}</p>
                    </div>
                </div>

                @endforeach
                @endif
               
               
                <!-- <div class="col-lg-4 col-md-6 wow bounceInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                    <div class="service__item active">
                        <div class="service-shape">
                            <img src="assets-new/images/shape/service-item-shape.png" alt="shape">
                        </div>
                        <div class="service__icon">
                            <img src="assets-new/images/icon/service-icon2.png" alt="icon">
                        </div>
                        <h4><a href="service-details.html">App Development</a></h4>
                        <p>We develop mobile applications that are intuitive and specially designed to meet specific needs of our clients. We craft user-friendly apps for androids and IOS and cross-platform solutions and assure flawless services.</p>
                    </div>
                </div>
               
                <div class="col-lg-4 col-md-6 wow bounceInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
                    <div class="service__item">
                        <div class="service-shape">
                            <img src="assets-new/images/shape/service-item-shape.png" alt="shape">
                        </div>
                        <div class="service__icon">
                            <img src="assets-new/images/icon/service-icon1.png" alt="icon">
                        </div>
                        <h4><a href="service-details.html">Support & Maintenance</a></h4>
                        <p>We provide the best maintenance service and support to ensure that your applications and software’s run flawlessly. Our hardworking team offers regular performance improvements by time to time updates and fixing bugs. </p>
                    </div>
                </div> -->

            </div>
        </div>
    </section>
    <!-- Service area end here -->




    <!-- About area start here -->
    <!-- <section class="about-area sub-bg pt-120">
            <div class="about__shape wow slideInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                <img src="assets-new/images/shape/about-line.png" alt="shape">
            </div>
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="about__left-item">
                            <div class="image big-image">
                                <img src="assets-new/images/about/about-image1.jpg" alt="image">
                            </div>
                            <div class="image sm-image">
                                <div class="video__btn-wrp">
                                    <div class="video-btn video-pulse">
                                        <a class="video-popup" href="https://www.youtube.com/watch?v=iVqz_4M5mA0"><i
                                                class="fa-solid fa-play"></i></a>
                                    </div>
                                </div>
                                <img src="assets-new/images/about/about-image2.png" alt="image">
                            </div>
                            <div class="circle-shape">
                                <img src="assets-new/images/shape/about-circle.png" alt="shape">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="section-header mb-40">
                            <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                                ABOUT
                            </h5>
                            <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">We Strive to
                                Offer Intelligent Business Solutions</h2>
                            <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">Aonsectetur
                                adipiscing elit aenean scelerisque augue vitae consequat aisque eget congue
                                velit in cursus sodales the
                                turpis euismod quis sapien euismod
                                quis sapien the condimentum nec lorem nulla augue.</p>
                        </div>
                        <div class="row g-4 wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="col-md-6">
                                <div class="about__right-item">
                                    <div class="icon">
                                        <img src="assets-new/images/icon/about-icon1.png" alt="icon">
                                    </div>
                                    <div class="content">
                                        <h4 class="mb-1">Best Services</h4>
                                        <p>Scelerisque augue the consequat sodales</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="about__right-item">
                                    <div class="icon">
                                        <img src="assets-new/images/icon/about-icon2.png" alt="icon">
                                    </div>
                                    <div class="content">
                                        <h4 class="mb-1">24/7 Call Support</h4>
                                        <p>Scelerisque augue the consequat sodales</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="about__info mt-50 wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <a href="about.html" class="btn-one">Explore More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                            <div class="d-flex gap-2 align-items-center">
                                <img src="assets-new/images/about/about-info.png" alt="image">
                                <div class="info">
                                    <h5>Ronald Richards</h5>
                                    <span class="sm-font">Co, Founder</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
    <section class="about-two-area  sub-bg pt-90">
        <div class="about__shape wow slideInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
            <img src="assets-new/images/shape/about-line.png" alt="shape">
        </div>
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="about-two__left-item">
                        <div class="dots">
                            <img class="sway_Y__animation" src="assets-new/images/shape/about-two-dot.png" alt="shape">
                        </div>
                        <div class="shape-halper">
                            <img class="sway__animation" src="assets-new/images/shape/about-circle-helper.png"
                                alt="shape">
                        </div>
                        <div class="image big-image about-bg">
                            <img src="{{$aboutUsFirst->image}}" alt="image">
                        </div>
                        <div class="image sm-image">
                            <img src="assets-new/images/about/about-two-image2.jpeg" alt="image" class="about-sm-img">
                        </div>
                        <div class="circle-shape">
                            <img class="animation__rotate" src="assets-new/images/shape/about-two-circle.png"
                                alt="shape">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="section-header mb-20">
                        <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                            ABOUT US
                        </h5>
                        <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">{{$aboutUsFirst->heading}}</h2>
                        <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                        {!! $aboutUsFirst->content !!}
                        </p>
                    </div>
                    <!-- <div class="about-two__right-item wow fadeInDown" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <ul>
                            <li><i class="fa-solid fa-check"></i>Technology Consultancy</li>
                            <li><i class="fa-solid fa-check"></i>We Provide best services</li>
                        </ul>
                        <ul>
                            <li><i class="fa-solid fa-check"></i>Maintenance And Support</li>
                            <li><i class="fa-solid fa-check"></i>Requirements Gathering</li>
                        </ul>
                    </div> -->
                    <div class="about__info mt-30 wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1500ms">
                        <a href="aboutus" class="btn-one">Explore More <i class="fa-regular fa-arrow-right-long"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About area end here -->

   

    <!-- Cause area start here -->
    <section class="case-area pt-50 pb-50">
        <div class="container">
            <div class="d-flex flex-wrap gap-4 align-items-center justify-content-between mb-40">
                <div class="section-header">
                    <h5 class="wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                        Industries We Serve
                    </h5>
                    <h2 class="wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">Industries We Serve</h2>
                </div>
                <a href="industry" class="btn-one wow fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">view All
                    <i class="fa-regular fa-arrow-right-long"></i></a>
            </div>
        </div>
        <div class="container">
            <div class="swiper case__slider">
                <div class="swiper-wrapper">
                    @if($industries)
                    @foreach($industries as $industry)
                    <div class="swiper-slide">
                        <div class="case__item">
                            <div class="image case__image">
                                <img src="{{ asset('storage/'.$industry->image ?? 'default/banner/path.jpg') }}" alt="image" class="img-serve">
                            </div>
                            <div class="case__content">
                                <h3><a href="{{$industry->slug}}" class="text-white primary-hover">{{$industry->title}}</a></h3>
                            </div>
                            <a href="{{$industry->slug}}" class="case__btn">
                                <i class="fa-regular fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                    @endif

                </div>
            </div>
        </div>
        <div class="mt-30 text-center wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
            <div class="dot case__dot"></div>
        </div>
    </section>
    <!-- Cause area end here -->

    <!-- Offer area start here -->
    <section class="offer-area secondary-bg pt-100 pb-100">
        <div class="offer__shadow wow fadeIn" data-wow-delay="200ms" data-wow-duration="1500ms">
            <img src="assets-new/images/shape/offer-shadow-shape.png" alt="shadow">
        </div>
        <div class="offer__shape-left">
            <img class="wow fadeInUpBig" data-wow-delay="400ms" data-wow-duration="1500ms"
                src="assets-new/images/shape/offer-bg-shape-left.png" alt="shape">
        </div>
        <div class="offer__shape-right">
            <img class="wow fadeInDownBig" data-wow-delay="400ms" data-wow-duration="1500ms"
                src="assets-new/images/shape/offer-bg-shape-right.png" alt="shape">
        </div>
        <div class="container">
            <div class="d-flex gap-4 flex-wrap align-items-center justify-content-between mb-95">
                <div class="section-header">
                    <h5 class="wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                        Our offering
                    </h5>
                    <h2 class="text-white wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">Our Technology Stack
                    </h2>
                </div>
                <a href="contactus" class="btn-one wow fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">Explore
                    More <i class="fa-regular fa-arrow-right-long"></i></a>
            </div>
            <div class="row g-4 gy-5 justify-content-center">
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="00ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18 0C10.3961 0 0 5.74724 0 18C0 29.9409 9.99921 36 18 36C31.7268 36 36 23.974 36 18C36 9.18425 29.2535 0 18 0ZM13.826 1.6937C11.948 3.29528 10.389 5.94567 9.38268 9.23386C8.07874 8.46142 6.8811 7.50472 5.81811 6.39213C8.01496 4.08898 10.7929 2.47323 13.826 1.6937ZM5.04567 7.25669C6.23622 8.49685 7.58976 9.55276 9.06378 10.389C8.51102 12.5362 8.18504 14.9173 8.14252 17.4189H1.17638C1.30394 13.6843 2.66457 10.1197 5.04567 7.25669ZM5.04567 28.7433C2.65748 25.8803 1.30394 22.3158 1.17638 18.5811H8.14252C8.18504 21.0898 8.51102 23.4638 9.06378 25.611C7.59685 26.4543 6.24331 27.5032 5.04567 28.7433ZM5.81811 29.615C6.8811 28.5024 8.07874 27.5457 9.38268 26.7732C10.389 30.0543 11.948 32.7118 13.826 34.3134C10.7929 33.5268 8.01496 31.911 5.81811 29.615ZM17.4189 34.7953C14.4 34.4126 11.7992 31.0394 10.3961 26.2063C12.5646 25.1079 14.9598 24.4913 17.4189 24.3992V34.7953ZM17.4189 23.2441C14.8535 23.3291 12.3591 23.9598 10.0984 25.0654C9.62362 23.0811 9.34016 20.8913 9.29764 18.5811H17.4189V23.2441ZM17.4189 17.4189H9.29764C9.34016 15.1087 9.62362 12.9189 10.0984 10.9346C12.3661 12.0402 14.8606 12.6709 17.4189 12.7559V17.4189ZM17.4189 11.6008C14.9528 11.5157 12.5646 10.8921 10.3961 9.7937C11.7992 4.95354 14.4 1.5874 17.4189 1.20472V11.6008ZM30.9543 7.25669C33.3354 10.1197 34.6961 13.6843 34.8236 17.4189H27.8646C27.8221 14.9102 27.4961 12.5362 26.9433 10.389C28.4102 9.54567 29.7638 8.49685 30.9543 7.25669ZM30.1819 6.38504C29.1189 7.49764 27.9213 8.45433 26.6173 9.22677C25.611 5.94567 24.052 3.29528 22.174 1.68661C25.2071 2.47323 27.985 4.08898 30.1819 6.38504ZM18.5811 1.20472C21.6 1.5874 24.2008 4.96063 25.6039 9.7937C23.4354 10.8921 21.0472 11.5087 18.5811 11.6008V1.20472ZM18.5811 12.7559C21.1465 12.6709 23.6409 12.0402 25.9016 10.9346C26.3764 12.9189 26.6598 15.1087 26.7024 17.4189H18.5811V12.7559ZM18.5811 18.5811H26.7024C26.6598 20.8913 26.3764 23.0811 25.9016 25.0654C23.6195 23.9424 21.1233 23.3213 18.5811 23.2441V18.5811ZM18.5811 34.7953V24.3992C21.0472 24.4843 23.4354 25.1079 25.6039 26.2063C24.2008 31.0465 21.6 34.4126 18.5811 34.7953ZM22.174 34.3063C24.052 32.7047 25.611 30.0543 26.6173 26.7661C27.9213 27.5386 29.1189 28.4953 30.1819 29.6079C27.985 31.911 25.2071 33.5268 22.174 34.3063ZM30.9543 28.7433C29.7638 27.5032 28.4102 26.4543 26.9433 25.611C27.4961 23.4638 27.8221 21.0827 27.8646 18.5811H34.8236C34.6961 22.3158 33.3354 25.8803 30.9543 28.7433Z"
                                    fill="#fff" />
                            </svg>
                        </div>
                        <h4 class="text-white mt-20">Website</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="100ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22.3329 3.58535L23.91 0.956761C23.9526 0.885641 23.9809 0.806813 23.9931 0.724776C24.0053 0.64274 24.0012 0.559103 23.9811 0.47864C23.961 0.398177 23.9252 0.322464 23.8758 0.255824C23.8265 0.189184 23.7644 0.132922 23.6933 0.0902496C23.6222 0.0475777 23.5434 0.0193317 23.4613 0.00712437C23.3793 -0.00508296 23.2957 -0.00101255 23.2152 0.0191032C23.1347 0.039219 23.059 0.0749861 22.9924 0.124362C22.9257 0.173739 22.8695 0.235758 22.8268 0.306877L21.1626 3.08072C20.1717 2.72831 19.1107 2.52621 18.0004 2.52621C16.8901 2.52621 15.829 2.72831 14.8381 3.08072L13.1739 0.306877C13.0878 0.163244 12.948 0.0597288 12.7855 0.0191032C12.623 -0.0215224 12.4511 0.00406979 12.3074 0.0902497C12.1638 0.17643 12.0603 0.316138 12.0196 0.47864C11.979 0.641142 12.0046 0.813128 12.0908 0.956761L13.6678 3.58535C10.6192 5.16111 8.52686 8.33789 8.52686 12.0004C8.52686 12.1679 8.59339 12.3285 8.71184 12.4469C8.83028 12.5654 8.99092 12.6319 9.15842 12.6319H26.8423C27.0098 12.6319 27.1705 12.5654 27.2889 12.4469C27.4074 12.3285 27.4739 12.1679 27.4739 12.0004C27.4733 8.33853 25.3815 5.16174 22.3329 3.58535ZM9.81399 11.3688C10.1374 7.13539 13.6855 3.78997 18.0004 3.78997C22.3152 3.78997 25.8634 7.13539 26.1868 11.3688H9.81399Z"
                                    fill="#fff" />
                                <path
                                    d="M22.4068 7.177H21.5744C21.464 7.177 21.3581 7.22085 21.2801 7.2989C21.202 7.37696 21.1582 7.48282 21.1582 7.5932V8.42561C21.1582 8.6555 21.3445 8.84181 21.5744 8.84181H22.4074C22.5178 8.84181 22.6237 8.79796 22.7017 8.71991C22.7798 8.64186 22.8236 8.536 22.8236 8.42561V7.5932C22.8234 7.48276 22.7795 7.3769 22.7013 7.29887C22.6231 7.22083 22.5172 7.177 22.4068 7.177ZM14.4257 7.177H13.5926C13.4822 7.177 13.3764 7.22085 13.2983 7.2989C13.2203 7.37696 13.1764 7.48282 13.1764 7.5932V8.42561C13.1764 8.6555 13.3627 8.84181 13.5926 8.84181H14.4257C14.536 8.84181 14.6419 8.79796 14.72 8.71991C14.798 8.64186 14.8419 8.536 14.8419 8.42561V7.5932C14.8419 7.48282 14.798 7.37696 14.72 7.2989C14.6419 7.22085 14.536 7.177 14.4257 7.177ZM26.8416 13.2634H9.15774C8.99024 13.2634 8.8296 13.33 8.71116 13.4484C8.59272 13.5668 8.52618 13.7275 8.52618 13.895V26.6343C8.52751 27.4433 8.8497 28.2188 9.42205 28.7905C9.9944 29.3623 10.7702 29.6837 11.5792 29.6842H12.3156V33.4774C12.3156 34.8681 13.4486 35.9999 14.8419 35.9999C16.2351 35.9999 17.3681 34.8681 17.3681 33.4774V29.6842H18.6313V33.4774C18.6313 34.8681 19.7643 35.9999 21.1575 35.9999C22.5508 35.9999 23.6838 34.8681 23.6838 33.4774V29.6842H24.4202C25.2293 29.6839 26.0051 29.3625 26.5775 28.7907C27.1499 28.2189 27.472 27.4434 27.4732 26.6343V13.895C27.4732 13.7275 27.4067 13.5668 27.2882 13.4484C27.1698 13.33 27.0091 13.2634 26.8416 13.2634ZM26.2101 26.6343C26.2092 27.1085 26.0203 27.5629 25.6847 27.8979C25.3491 28.2329 24.8944 28.4211 24.4202 28.421H23.0522C22.8847 28.421 22.7241 28.4876 22.6057 28.606C22.4872 28.7245 22.4207 28.8851 22.4207 29.0526V33.4774C22.4207 33.8124 22.2876 34.1337 22.0507 34.3706C21.8138 34.6074 21.4925 34.7405 21.1575 34.7405C20.8225 34.7405 20.5012 34.6074 20.2644 34.3706C20.0275 34.1337 19.8944 33.8124 19.8944 33.4774V29.0526C19.8944 28.8851 19.8279 28.7245 19.7094 28.606C19.591 28.4876 19.4303 28.421 19.2628 28.421H16.7366C16.5691 28.421 16.4084 28.4876 16.29 28.606C16.1715 28.7245 16.105 28.8851 16.105 29.0526V33.4774C16.105 33.8124 15.9719 34.1337 15.735 34.3706C15.4981 34.6074 15.1769 34.7405 14.8419 34.7405C14.5069 34.7405 14.1856 34.6074 13.9487 34.3706C13.7118 34.1337 13.5787 33.8124 13.5787 33.4774V29.0526C13.5787 28.8851 13.5122 28.7245 13.3937 28.606C13.2753 28.4876 13.1147 28.421 12.9472 28.421H11.5798C11.1056 28.4209 10.6509 28.2327 10.3153 27.8978C9.97962 27.5629 9.79048 27.1085 9.78931 26.6343V14.5266H26.2101V26.6343ZM30.3153 13.2634C29.0963 13.2634 28.1048 14.2562 28.1048 15.4764V24.3133C28.1048 25.5335 29.0963 26.5263 30.3153 26.5263C31.5342 26.5263 32.5258 25.5335 32.5258 24.3133V15.4764C32.5254 14.89 32.2925 14.3277 31.8781 13.9129C31.4637 13.498 30.9017 13.2644 30.3153 13.2634ZM31.2626 24.3133C31.2626 24.8369 30.8376 25.2632 30.3153 25.2632C29.793 25.2632 29.3679 24.8369 29.3679 24.3133V15.4764C29.3679 14.9529 29.793 14.5266 30.3153 14.5266C30.8376 14.5266 31.2626 14.9529 31.2626 15.4764V24.3133ZM5.68412 13.2634C4.46519 13.2634 3.47363 14.2562 3.47363 15.4764V24.3133C3.47363 25.5335 4.46519 26.5263 5.68412 26.5263C6.90305 26.5263 7.89461 25.5335 7.89461 24.3133V15.4764C7.89427 14.89 7.66136 14.3277 7.24696 13.9129C6.83255 13.498 6.27051 13.2644 5.68412 13.2634ZM6.63147 24.3133C6.63147 24.8369 6.20643 25.2632 5.68412 25.2632C5.16181 25.2632 4.73677 24.8369 4.73677 24.3133V15.4764C4.73677 14.9529 5.16181 14.5266 5.68412 14.5266C6.20643 14.5266 6.63147 14.9529 6.63147 15.4764V24.3133Z"
                                    fill="#fff" />
                            </svg>
                        </div>
                        <h4 class="text-white mt-20">Android</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg width="36" height="36" viewBox="0 0 40 40" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_602_122)">
                                    <path
                                        d="M25.368 0.727224L25.3301 0L24.6063 0.0778922C24.5353 0.0854747 17.5395 0.928503 17.0597 8.75012L17.0115 9.53318L17.7945 9.48011C17.8745 9.47459 25.7981 8.84249 25.368 0.727224ZM24.0025 1.60058C23.8708 6.3141 20.2037 7.62517 18.5204 7.97878C19.1614 3.39831 22.4832 2.00245 24.0025 1.60058Z"
                                        fill="#fff" />
                                    <path
                                        d="M32.1109 25.8609L31.6704 25.7182C29.0048 24.8566 27.2147 22.415 27.2147 19.6426C27.2147 17.1763 28.6092 14.9705 30.8549 13.8855L31.525 13.5622L31.1514 12.9191C30.9914 12.6434 29.4963 10.2011 26.3379 9.39256C23.8329 8.7515 21.0164 9.31881 17.9634 11.0793C16.671 10.2949 12.3779 8.03393 8.9624 10.3004C8.29377 10.6699 1.20696 14.9153 4.89546 26.3703C5.00369 26.6267 7.57551 32.652 10.6188 34.9088C11.4398 35.6933 13.5394 36.6735 15.9389 35.0377C16.3546 34.8661 19.136 33.7956 20.9006 35.0494C21.552 35.4954 22.6894 36.0007 23.8908 36.0007C24.8021 36.0007 25.7499 35.7105 26.5509 34.8833C26.9245 34.56 30.3373 31.514 32.1109 26.6888L32.1626 26.5482L32.1109 25.8609ZM25.63 33.8556L25.5769 33.9059C24.0652 35.4934 21.7733 33.9748 21.6885 33.9183C20.7869 33.2772 19.7426 33.0684 18.763 33.0684C16.9853 33.0684 15.4219 33.757 15.322 33.8018L15.2096 33.8652C13.1286 35.3176 11.7038 34.0396 11.5528 33.8942L11.4715 33.8245C8.71908 31.8173 6.1893 25.8926 6.18586 25.8906C2.73378 15.1593 9.34704 11.6494 9.62828 11.5067L9.7041 11.4619C12.9073 9.31122 17.5119 12.4242 17.5574 12.4552L17.9248 12.7075L18.3053 12.4779C21.1729 10.7443 23.7605 10.1549 25.996 10.7278C27.8171 11.1937 28.9779 12.3318 29.5459 13.0314C27.2388 14.4452 25.8368 16.9123 25.8368 19.6426C25.8368 22.7831 27.722 25.5735 30.5944 26.7873C28.8263 31.1031 25.6637 33.8273 25.63 33.8556Z"
                                        fill="#fff" />
                                </g>
                                <defs>
                                    <clipPath>
                                        <rect width="36" height="36" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">IOS</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="300ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24" id="AmazonAws" class="tech-img">
                                <polygon points="20.189 12.33 20.189 12.33 20.188 12.33" fill="#ffffff" class="color000000 svgShape"></polygon>
                                <path d="M.106 14.677c3.13 2.855 7.272 4.573 11.87 4.573 3.28 0 7.096-1.04 9.722-3 .431-.323.056-.815-.383-.613-2.946 1.258-6.146 1.871-9.06 1.871-4.318 0-8.493-1.202-11.877-3.186C.082 14.145-.141 14.452.106 14.677zM17.181 5.16c0-.136-.073-.202-.2-.202H16.24c-.011-.001-.023-.001-.034-.001-.104 0-.2.03-.279.082-.056.048-.112.154-.16.315l-1.381 5.403-1.261-5.403c-.031-.154-.088-.267-.151-.315-.064-.056-.168-.081-.32-.081h-.636c-.012-.001-.023-.001-.035-.001-.106 0-.205.03-.287.082-.063.048-.111.154-.151.315L10.3 10.693 8.958 5.354c-.047-.154-.095-.267-.16-.315-.055-.056-.159-.081-.31-.081H7.705c-.127 0-.191.073-.191.202l.001.006C7.527 5.28 7.552 5.39 7.586 5.484l1.875 6.235c.048.153.104.266.168.314.064.057.16.081.304.081l.686-.001c.143 0 .255-.024.32-.081.063-.057.11-.162.15-.323l1.23-5.193 1.238 5.201c.031.162.087.267.15.323.065.057.169.081.32.081h.686c.01.001.019.001.029.001.102 0 .197-.03.275-.082.064-.048.12-.153.168-.314l1.923-6.234L17.105 5.5c.025-.066.045-.133.059-.21C17.172 5.241 17.181 5.201 17.181 5.16zM21.682 10.202c0 .008 0 .014 0 .022 0 .314-.164.589-.415.744-.271.178-.663.267-1.165.267-.32 0-.631-.032-.95-.097-.312-.065-.607-.161-.878-.282-.08-.032-.152-.065-.2-.081-.048-.016-.096-.024-.144-.024-.119 0-.183.081-.183.25v.411c.001.082.018.16.048.226.032.073.119.154.247.225.208.121.519.226.918.323.399.096.813.144 1.228.144.408 0 .782-.057 1.141-.169.343-.105.638-.25.886-.452.247-.194.439-.435.583-.71.135-.274.207-.589.207-.936 0-.419-.12-.798-.367-1.129-.247-.33-.663-.589-1.237-.775l-1.134-.362c-.423-.137-.718-.291-.877-.445-.16-.153-.24-.347-.24-.573 0-.33.128-.564.375-.717.247-.154.607-.225 1.062-.225.018 0 .037 0 .056 0 .534 0 1.042.115 1.476.314l-.004-.002c.092.052.194.086.307.099.12 0 .184-.089.184-.259V5.614c.001-.008.001-.017.001-.026 0-.09-.027-.173-.072-.24l-.001-.002c-.063-.082-.143-.151-.239-.2C22.216 5.096 22.104 5.048 21.96 5c-.143-.047-.295-.088-.455-.128-.168-.032-.335-.065-.518-.089-.176-.024-.36-.032-.535-.032-.351 0-.686.041-1.006.137-.32.096-.59.233-.83.419-.24.177-.431.403-.575.661-.143.259-.216.557-.216.895.002.443.152.851.4 1.17.263.363.694.637 1.277.821l1.157.364c.391.129.663.267.807.419.134.14.216.332.216.543 0 .008 0 .014 0 .021C21.682 10.201 21.682 10.201 21.682 10.202z" fill="#ffffff" class="color000000 svgShape"></path>
                                <path d="M22.424 18.169c1.405-1.193 1.772-3.685 1.485-4.048-.287-.355-2.754-.661-4.254.403-.232.17-.192.396.063.364.854-.105 2.738-.33 3.074.104.335.428-.375 2.227-.695 3.025C22.001 18.258 22.209 18.355 22.424 18.169zM4.52 7.944c-.295-.04-.574-.065-.846-.065-.822 0-1.468.21-1.955.629-.487.418-.726.976-.726 1.661 0 .646.199 1.162.59 1.549.391.387.926.58 1.596.58.942 0 1.725-.371 2.347-1.112l.016.037c.076.16.159.315.232.438l.006.01c.083.132.177.257.281.369C6.14 12.113 6.22 12.154 6.3 12.154h.001c.077-.003.149-.03.207-.073l.503-.338c.104-.081.152-.162.152-.242 0-.057-.016-.121-.056-.185-.112-.21-.192-.404-.256-.582-.056-.177-.088-.418-.088-.717l-.016.001V7.404c0-.887-.223-1.549-.662-1.983C5.638 4.985 4.944 4.767 3.994 4.767c-.015 0-.031 0-.046 0-.426 0-.84.056-1.2.153C2.357 5.017 2.022 5.138 1.743 5.283L1.739 5.284c-.085.037-.16.095-.22.167-.04.057-.056.154-.056.283v.395c0 .169.056.25.168.25h.001c.045-.002.088-.01.126-.023l.016-.004C1.87 6.321 1.963 6.286 2.038 6.25 2.317 6.137 2.605 6.048 2.9 5.975c.295-.073.583-.104.863-.104.614 0 1.045.12 1.3.371.248.25.375.677.375 1.29v.589C5.12 8.049 4.815 7.984 4.52 7.944zM5.455 9.025v.338c0 .274-.033.508-.08.701-.048.194-.144.364-.272.517C4.888 10.823 4.632 11 4.345 11.097c-.288.097-.559.145-.822.145-.368 0-.647-.097-.838-.299-.2-.193-.295-.476-.295-.855 0-.403.127-.709.39-.926.264-.218.655-.323 1.19-.323.265 0 .525.018.75.048l.034.004C5.008 8.925 5.257 8.973 5.455 9.025z" fill="#ffffff" class="color000000 svgShape"></path>
                            </svg>
                        </div>
                        <h4 class="text-white mt-20">Aws</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="400ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" id="Mysql" class="tech-img">
                                <path fill="#ffffff" d="M116.948 97.807c-6.863-.187-12.104.452-16.585 2.341-1.273.537-3.305.552-3.513 2.147.7.733.809 1.829 1.365 2.731 1.07 1.73 2.876 4.052 4.488 5.268 1.762 1.33 3.577 2.751 5.465 3.902 3.358 2.047 7.107 3.217 10.34 5.268 1.906 1.21 3.799 2.733 5.658 4.097.92.675 1.537 1.724 2.732 2.147v-.194c-.628-.8-.79-1.898-1.366-2.733l-2.537-2.537c-2.48-3.292-5.629-6.184-8.976-8.585-2.669-1.916-8.642-4.504-9.755-7.609l-.195-.195c1.892-.214 4.107-.898 5.854-1.367 2.934-.786 5.556-.583 8.585-1.365l4.097-1.171v-.78c-1.531-1.571-2.623-3.651-4.292-5.073-4.37-3.72-9.138-7.437-14.048-10.537-2.724-1.718-6.089-2.835-8.976-4.292-.971-.491-2.677-.746-3.318-1.562-1.517-1.932-2.342-4.382-3.511-6.633-2.449-4.717-4.854-9.868-7.024-14.831-1.48-3.384-2.447-6.72-4.293-9.756-8.86-14.567-18.396-23.358-33.169-32-3.144-1.838-6.929-2.563-10.929-3.513-2.145-.129-4.292-.26-6.438-.391-1.311-.546-2.673-2.149-3.902-2.927-4.894-3.092-17.448-9.817-21.072-.975-2.289 5.581 3.421 11.025 5.462 13.854 1.434 1.982 3.269 4.207 4.293 6.438.674 1.467.79 2.938 1.367 4.489 1.417 3.822 2.652 7.98 4.487 11.511.927 1.788 1.949 3.67 3.122 5.268.718.981 1.951 1.413 2.145 2.927-1.204 1.686-1.273 4.304-1.95 6.44-3.05 9.615-1.899 21.567 2.537 28.683 1.36 2.186 4.567 6.871 8.975 5.073 3.856-1.57 2.995-6.438 4.098-10.732.249-.973.096-1.689.585-2.341v.195l3.513 7.024c2.6 4.187 7.212 8.562 11.122 11.514 2.027 1.531 3.623 4.177 6.244 5.073v-.196h-.195c-.508-.791-1.303-1.119-1.951-1.755-1.527-1.497-3.225-3.358-4.487-5.073-3.556-4.827-6.698-10.11-9.561-15.609-1.368-2.627-2.557-5.523-3.709-8.196-.444-1.03-.438-2.589-1.364-3.122-1.263 1.958-3.122 3.542-4.098 5.854-1.561 3.696-1.762 8.204-2.341 12.878-.342.122-.19.038-.391.194-2.718-.655-3.672-3.452-4.683-5.853-2.554-6.07-3.029-15.842-.781-22.829.582-1.809 3.21-7.501 2.146-9.172-.508-1.666-2.184-2.63-3.121-3.903-1.161-1.574-2.319-3.646-3.124-5.464-2.09-4.731-3.066-10.044-5.267-14.828-1.053-2.287-2.832-4.602-4.293-6.634-1.617-2.253-3.429-3.912-4.683-6.635-.446-.968-1.051-2.518-.391-3.513.21-.671.508-.951 1.171-1.17 1.132-.873 4.284.29 5.462.779 3.129 1.3 5.741 2.538 8.392 4.294 1.271.844 2.559 2.475 4.097 2.927h1.756c2.747.631 5.824.195 8.391.975 4.536 1.378 8.601 3.523 12.292 5.854 11.246 7.102 20.442 17.21 26.732 29.269 1.012 1.942 1.45 3.794 2.341 5.854 1.798 4.153 4.063 8.426 5.852 12.488 1.786 4.052 3.526 8.141 6.05 11.513 1.327 1.772 6.451 2.723 8.781 3.708 1.632.689 4.307 1.409 5.854 2.34 2.953 1.782 5.815 3.903 8.586 5.855 1.383.975 5.64 3.116 5.852 4.879zM29.729 23.466c-1.431-.027-2.443.156-3.513.389v.195h.195c.683 1.402 1.888 2.306 2.731 3.513.65 1.367 1.301 2.732 1.952 4.097l.194-.193c1.209-.853 1.762-2.214 1.755-4.294-.484-.509-.555-1.147-.975-1.755-.556-.811-1.635-1.272-2.339-1.952z" class="color00618a svgShape"></path>
                            </svg>
                        </div>
                        <h4 class="text-white mt-20">MySql</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="500ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="Python" class="tech-img">
                                <path d="m11.727 0c-.967.001-1.914.086-2.834.248l.098-.014c-2.423.428-2.862 1.324-2.862 2.976v2.182h5.726v.727h-7.874c-.02 0-.043-.001-.066-.001-1.737 0-3.184 1.239-3.507 2.881l-.004.023c-.256.872-.403 1.874-.403 2.91s.147 2.038.422 2.985l-.019-.076c.407 1.695 1.379 2.902 3.04 2.902h1.969v-2.616c.045-1.953 1.622-3.523 3.574-3.557h.003 5.719c1.584-.013 2.863-1.299 2.863-2.885 0-.009 0-.017 0-.026v.001-5.452c-.104-1.561-1.314-2.81-2.848-2.975l-.014-.001c-.866-.149-1.863-.234-2.879-.234-.036 0-.071 0-.107 0h.005zm-3.096 1.755h.017c.603 0 1.091.489 1.091 1.091s-.489 1.091-1.091 1.091c-.601 0-1.089-.487-1.091-1.088 0-.002 0-.005 0-.008 0-.596.48-1.08 1.074-1.086h.001z" fill="#ffffff" class="color000000 svgShape"></path>
                                <path d="m18.287 6.119v2.542c-.022 1.977-1.604 3.578-3.572 3.63h-.005-5.719c-1.584.033-2.856 1.322-2.862 2.909v5.453c0 1.551 1.349 2.464 2.862 2.91.855.277 1.839.437 2.86.437s2.005-.16 2.927-.456l-.068.019c1.44-.417 2.862-1.258 2.862-2.91v-2.184h-5.719v-.727h8.582c1.664 0 2.284-1.161 2.863-2.902.28-.87.441-1.871.441-2.91s-.161-2.04-.46-2.979l.019.07c-.411-1.656-1.2-2.902-2.863-2.902zm-3.216 13.807h.017c.603 0 1.091.489 1.091 1.091s-.489 1.091-1.091 1.091c-.603 0-1.091-.489-1.091-1.091 0-.001 0-.003 0-.004 0-.002 0-.005 0-.007 0-.595.48-1.077 1.074-1.08z" fill="#ffffff" class="color000000 svgShape"></path>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">Phython</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="600ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" viewBox="0 0 24 24" id="Java" class="tech-img">
                                <path d="M4.44,22.324c9.472,1.553,17.265-0.7,14.808-1.82c0,0,0.671,0.559-0.738,0.991c-2.681,0.822-11.16,1.069-13.514,0.033c-0.846-0.373,0.742-0.89,1.24-0.998c0.521-0.114,0.819-0.093,0.819-0.093C6.111,19.766,0.966,21.754,4.44,22.324z" fill="#ffffff" class="color000000 svgShape"></path>
                                <path d="M20.75 21.726c0 0-.299.775-3.532 1.391-3.646.694-8.146.613-10.813.168 0-.001.547.457 3.355.639C14.033 24.201 20.595 23.771 20.75 21.726zM15.195 16.549c-2.746.535-4.332.517-6.341.308-1.552-.163-.536-.924-.536-.924-4.019 1.348 2.237 2.879 7.852 1.218C15.574 16.938 15.195 16.549 15.195 16.549zM17.058 17.584c-.02.056-.089.117-.089.118 5.946-1.581 3.76-5.573.917-4.562-.25.09-.381.297-.381.297s.158-.064.509-.138C19.452 12.995 21.51 15.244 17.058 17.584zM9.243 7.627c-1.106 1.681.544 3.486 2.792 5.539-.877-2.004-3.851-3.759.001-6.836C16.84 2.494 14.374 0 14.374 0 15.37 3.962 10.868 5.158 9.243 7.627z" fill="#ffffff" class="color000000 svgShape"></path>
                                <path d="M17.347 4.902c0-.001-8.123 2.051-4.243 6.573 1.145 1.333-.301 2.533-.301 2.533s2.906-1.518 1.571-3.418C13.127 8.818 12.171 7.938 17.347 4.902zM8.887 18.56c-3.648 1.031 2.219 3.162 6.865 1.149-.76-.3-1.306-.646-1.306-.646-2.071.398-3.032.429-4.913.211C7.98 19.094 8.887 18.56 8.887 18.56z" fill="#ffffff" class="color000000 svgShape"></path>
                                <path d="M15.992,14.67c0.456-0.315,1.086-0.587,1.086-0.587s-1.792,0.325-3.577,0.477c-2.184,0.185-4.529,0.221-5.705,0.062C5.01,14.246,9.323,13.21,9.323,13.21s-1.675-0.114-3.733,0.892C3.153,15.293,11.614,15.835,15.992,14.67z" fill="#ffffff" class="color000000 svgShape"></path>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">Java</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="700ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" id="NodeJs" class="tech-img">
                                <path fill="#ffffff" d="M112.771 30.334l-44.097-25.605c-2.781-1.584-6.402-1.584-9.205 0l-44.568 25.605c-2.87 1.651-4.901 4.754-4.901 8.073v51.142c0 3.319 2.084 6.423 4.954 8.083l11.775 6.688c5.628 2.772 7.617 2.772 10.178 2.772 8.333 0 13.093-5.039 13.093-13.828v-50.49c0-.713-.371-1.774-1.071-1.774h-5.623c-.712 0-2.306 1.061-2.306 1.773v50.49c0 3.896-3.524 7.773-10.11 4.48l-12.167-7.013c-.424-.23-.723-.693-.723-1.181v-51.142c0-.482.555-.966.982-1.213l44.424-25.561c.415-.235 1.025-.235 1.439 0l43.882 25.555c.42.253.272.722.272 1.219v51.142c0 .488.183.963-.232 1.198l-44.086 25.576c-.378.227-.847.227-1.261 0l-11.307-6.749c-.341-.198-.746-.269-1.073-.086-3.146 1.783-3.726 2.02-6.677 3.043-.726.253-1.797.692.41 1.929l14.798 8.754c1.417.82 3.027 1.246 4.647 1.246 1.642 0 3.25-.426 4.667-1.246l43.885-25.582c2.87-1.672 4.23-4.764 4.23-8.083v-51.142c0-3.319-1.36-6.414-4.229-8.073zM77.91 81.445c-11.726 0-14.309-3.235-15.17-9.066-.1-.628-.633-1.379-1.272-1.379h-5.731c-.709 0-1.279.86-1.279 1.566 0 7.466 4.059 16.512 23.453 16.512 14.039 0 22.088-5.455 22.088-15.109 0-9.572-6.467-12.084-20.082-13.886-13.762-1.819-15.16-2.738-15.16-5.962 0-2.658 1.184-6.203 11.374-6.203 9.105 0 12.461 1.954 13.842 8.091.118.577.645.991 1.24.991h5.754c.354 0 .692-.143.94-.396.24-.272.367-.613.335-.979-.891-10.568-7.912-15.493-22.112-15.493-12.631 0-20.166 5.334-20.166 14.275 0 9.698 7.497 12.378 19.622 13.577 14.505 1.422 15.633 3.542 15.633 6.395 0 4.955-3.978 7.066-13.309 7.066z" class="color83cd29 svgShape"></path>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">Node Js</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="800ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <!-- <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M17.9999 10.2061C15.6829 10.2061 13.7979 12.0901 13.7979 14.406C13.7979 16.722 15.6828 18.606 17.9999 18.606C20.317 18.606 22.202 16.7219 22.202 14.406C22.202 12.0901 20.317 10.2061 17.9999 10.2061ZM17.9999 17.4061C16.3446 17.4061 14.9979 16.0601 14.9979 14.406C14.9979 12.7519 16.3446 11.406 17.9999 11.406C19.6552 11.406 21.002 12.7519 21.002 14.406C21.002 16.0601 19.6552 17.4061 17.9999 17.4061Z"
                                        fill="#fff" />
                                    <path
                                        d="M25.1903 18.0102C25.192 17.882 25.2001 17.7544 25.2001 17.626C25.2001 10.7685 22.7292 4.40667 18.4208 0.171803C18.3084 0.0616816 18.1574 0 18 0C17.8427 0 17.6917 0.0616816 17.5793 0.171803C13.2709 4.40667 10.8 10.7685 10.8 17.626C10.8 17.7544 10.8081 17.882 10.8098 18.0102C7.91877 19.5144 6 23.5346 6 28.1996C6 28.3587 6.06321 28.5113 6.17573 28.6238C6.28825 28.7364 6.44085 28.7996 6.59998 28.7996H13.5941C13.5948 28.7996 13.5954 28.7999 13.5961 28.7999H13.9297L12.6759 30.8884C12.6212 30.9795 12.5917 31.0834 12.5904 31.1896C12.589 31.2958 12.6159 31.4005 12.6683 31.4928C12.7206 31.5852 12.7965 31.6621 12.8882 31.7156C12.9799 31.7691 13.0842 31.7972 13.1904 31.7972H22.7925C22.8986 31.7972 23.0029 31.7691 23.0946 31.7156C23.1863 31.6621 23.2622 31.5852 23.3145 31.4928C23.3669 31.4005 23.3938 31.2958 23.3925 31.1896C23.3911 31.0834 23.3616 30.9795 23.3069 30.8884L22.053 28.7999H22.404C22.4047 28.7999 22.4053 28.7996 22.406 28.7996H29.4001C29.5592 28.7996 29.7118 28.7364 29.8243 28.6238C29.9369 28.5113 30.0001 28.3587 30.0001 28.1996C30.0001 23.5347 28.0814 19.5144 25.1903 18.0102ZM18.0001 1.45473C19.2677 2.78406 20.3501 4.32033 21.2367 6.00572H14.7634C15.6501 4.32026 16.7325 2.78399 18.0001 1.45473ZM7.21177 27.5996C7.35472 23.9749 8.78488 20.794 10.8614 19.374C11.0423 22.2454 11.6673 25.0445 12.6977 27.5996H7.21177ZM14.2504 30.5973L15.3293 28.7999H20.6533L21.7325 30.5973H14.2504ZM22.0117 27.5999H13.9884C12.6868 24.5589 12.0001 21.1194 12.0001 17.626C12.0001 13.8965 12.767 10.3296 14.1786 7.20568H21.8216C23.2332 10.3296 24.0001 13.8965 24.0001 17.626C24.0001 21.1195 23.3134 24.5589 22.0117 27.5999ZM23.3024 27.5996C24.3329 25.0445 24.9579 22.2454 25.1387 19.374C27.2153 20.794 28.6454 23.9749 28.7884 27.5996H23.3024ZM18.0001 32.4005C17.9213 32.4005 17.8433 32.416 17.7705 32.4462C17.6977 32.4763 17.6315 32.5205 17.5758 32.5762C17.5201 32.632 17.4759 32.6981 17.4458 32.7709C17.4156 32.8437 17.4001 32.9217 17.4001 33.0005V35.3999C17.4001 35.559 17.4633 35.7116 17.5758 35.8242C17.6883 35.9367 17.8409 35.9999 18.0001 35.9999C18.1592 35.9999 18.3118 35.9367 18.4243 35.8242C18.5368 35.7116 18.6001 35.559 18.6001 35.3999V33.0006C18.6001 32.9218 18.5845 32.8437 18.5544 32.7709C18.5243 32.6981 18.4801 32.632 18.4243 32.5763C18.3686 32.5205 18.3025 32.4763 18.2297 32.4462C18.1569 32.416 18.0789 32.4005 18.0001 32.4005ZM14.9969 32.4005C14.9181 32.4005 14.8401 32.416 14.7673 32.4462C14.6945 32.4763 14.6283 32.5205 14.5726 32.5762C14.5169 32.632 14.4727 32.6981 14.4426 32.7709C14.4124 32.8437 14.3969 32.9217 14.3969 33.0005V34.1993C14.3969 34.3584 14.4601 34.5111 14.5726 34.6236C14.6851 34.7361 14.8377 34.7993 14.9969 34.7993C15.156 34.7993 15.3086 34.7361 15.4211 34.6236C15.5336 34.5111 15.5969 34.3584 15.5969 34.1993V33.0005C15.5968 32.8414 15.5336 32.6888 15.4211 32.5763C15.3086 32.4637 15.156 32.4005 14.9969 32.4005ZM21.0033 32.4005C20.9246 32.4005 20.8465 32.416 20.7737 32.4462C20.7009 32.4763 20.6348 32.5205 20.5791 32.5762C20.5234 32.632 20.4792 32.6981 20.449 32.7709C20.4189 32.8437 20.4034 32.9217 20.4034 33.0005V34.1993C20.4034 34.3584 20.4666 34.5111 20.5791 34.6236C20.6916 34.7361 20.8442 34.7993 21.0033 34.7993C21.1625 34.7993 21.3151 34.7361 21.4276 34.6236C21.5401 34.5111 21.6033 34.3584 21.6033 34.1993V33.0005C21.6033 32.8414 21.5401 32.6888 21.4276 32.5763C21.3151 32.4637 21.1625 32.4005 21.0033 32.4005Z"
                                        fill="#fff" />
                                </svg> -->

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" id="react" class="tech-img">
                                <path d="m35.93 18.21-1.2-.38c.07-.27.13-.54.19-.81.9-4.38.31-7.91-1.7-9.07s-5.09 0-8.28 2.83c-.31.26-.62.55-.92.84l-.62-.56c-3.34-3-6.69-4.22-8.7-3.06s-2.5 4.43-1.7 8.58q.12.6.27 1.23c-.47.13-.93.28-1.37.43C8 19.61 5.49 21.75 5.49 24s2.69 4.59 6.77 6c.32.11.66.21 1 .31-.11.45-.21.89-.29 1.32-.77 4.08-.17 7.32 1.76 8.43s5.32 0 8.57-2.87l.77-.72c.33.33.67.63 1 .92 3.14 2.7 6.25 3.8 8.17 2.68s2.63-4.62 1.8-8.85c-.07-.33-.14-.66-.23-1l.69-.22c4.25-1.4 7-3.68 7-6s-2.58-4.42-6.57-5.79ZM35 28.47l-.63.2A36 36 0 0 0 32.51 24a36.16 36.16 0 0 0 1.8-4.62c.38.11.75.22 1.1.34 3.43 1.18 5.52 2.93 5.52 4.27s-2.26 3.27-5.93 4.48Zm-1.52 3a13.3 13.3 0 0 1 .17 4.89 3.27 3.27 0 0 1-1.21 2.3c-1.17.67-3.66-.21-6.35-2.52-.31-.27-.62-.55-.93-.85a38.11 38.11 0 0 0 3.1-3.94 37.68 37.68 0 0 0 5-.77c.1.31.17.61.23.9Zm-15.37 7.08a3.29 3.29 0 0 1-2.59.1c-1.17-.68-1.66-3.28-1-6.76q.11-.6.27-1.23a37 37 0 0 0 5 .72A39.63 39.63 0 0 0 23 35.31l-.7.65a13.56 13.56 0 0 1-4.19 2.59Zm-5.34-10.09a13.34 13.34 0 0 1-4.31-2.29A3.29 3.29 0 0 1 7.07 24c0-1.35 2-3.07 5.36-4.24.41-.14.84-.27 1.28-.4a38.16 38.16 0 0 0 1.8 4.64 37 37 0 0 0-1.82 4.74c-.32-.08-.62-.18-.92-.28Zm1.79-12.18c-.69-3.56-.23-6.24.93-6.91s4 .31 6.86 2.87c.19.16.37.33.56.51a37.4 37.4 0 0 0-3.15 3.9 37.87 37.87 0 0 0-4.94.77c-.1-.42-.18-.77-.26-1.14Zm16 3.94a47.9 47.9 0 0 0-1.13-1.85c1.18.15 2.32.35 3.38.59-.32 1-.72 2.09-1.19 3.19-.36-.64-.72-1.28-1.09-1.93ZM24 13.88a33.48 33.48 0 0 1 2.18 2.63c-.73 0-1.46-.05-2.2-.05s-1.46 0-2.18.05c.74-.95 1.48-1.83 2.2-2.63Zm-6.55 6.35q-.55 1-1 1.92a37.22 37.22 0 0 1-1.18-3.21c1.06-.23 2.19-.43 3.36-.57-.39.6-.77 1.23-1.13 1.86Zm1.16 9.45a32.43 32.43 0 0 1-3.41-.55c.33-1.05.73-2.15 1.2-3.26.33.64.68 1.28 1 1.91.45.65.83 1.28 1.23 1.9Zm5.43 4.49a34.21 34.21 0 0 1-2.23-2.67c.71 0 1.44.05 2.17.05s1.5 0 2.23-.05a32.53 32.53 0 0 1-2.15 2.67Zm7.55-8.36a34.49 34.49 0 0 1 1.24 3.26 33 33 0 0 1-3.45.58c.38-.61.76-1.23 1.13-1.88s.76-1.31 1.1-1.96ZM29.17 27c-.58 1-1.18 2-1.78 2.87-1.1.07-2.23.11-3.39.11s-2.27 0-3.35-.1C20 28.94 19.41 28 18.84 27c-.57-1-1.1-2-1.58-3 .48-1 1-2 1.57-3q.87-1.48 1.8-2.85c1.1-.09 2.23-.13 3.37-.13 1.15 0 2.28 0 3.38.13.61.9 1.21 1.85 1.78 2.84s1.11 2 1.6 3Q30 25.48 29.17 27Zm3.26-17.68c1.24.72 1.72 3.6.94 7.38 0 .24-.11.49-.17.74a37.69 37.69 0 0 0-5-.79 38 38 0 0 0-3.12-3.9c.28-.27.56-.53.85-.78 2.78-2.38 5.33-3.32 6.5-2.65Z" fill="#ffffff" class="color000000 svgShape"></path>
                                <circle cx="24" cy="23.97" r="3.31" fill="#ffffff" class="color000000 svgShape"></circle>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">React</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 wow bounceInUp" data-wow-delay="900ms"
                    data-wow-duration="1500ms">
                    <div class="offer__item">
                        <div class="shape-top">
                            <img src="assets-new/images/shape/offter-item-shape-top.png" alt="shape">
                        </div>
                        <div class="shape-bottom">
                            <img src="assets-new/images/shape/offter-item-shape-bottom.png" alt="shape">
                        </div>
                        <div class="offer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="Php" class="tech-img">
                                <path d="m12 5.601c-.035 0-.076 0-.116 0-1.61 0-3.18.175-4.69.507l.144-.027c-1.442.303-2.718.751-3.91 1.343l.094-.042c-1.011.487-1.867 1.139-2.57 1.93l-.007.008c-.571.624-.927 1.453-.945 2.364v.004c.019.914.374 1.741.946 2.367l-.002-.003c.71.799 1.566 1.451 2.529 1.917l.048.021c1.098.549 2.374.998 3.71 1.282l.106.019c1.366.305 2.936.48 4.546.48h.123-.006.116c1.61 0 3.18-.175 4.69-.507l-.144.027c1.442-.303 2.718-.751 3.91-1.343l-.094.042c1.011-.487 1.867-1.139 2.57-1.93l.007-.008c.571-.624.927-1.453.945-2.364v-.004c-.018-.915-.374-1.744-.947-2.371l.002.003c-.71-.799-1.566-1.451-2.529-1.917l-.048-.021c-1.098-.549-2.374-.998-3.71-1.282l-.106-.019c-1.366-.305-2.936-.48-4.546-.48-.041 0-.082 0-.123 0h.006zm-3.12 7.264c-.131.119-.28.221-.442.301l-.011.005c-.141.068-.308.131-.482.179l-.021.005c-.172.062-.371.099-.579.099-.008 0-.016 0-.024 0h.001-1.972l-.32 1.963h-1.447l1.28-6.675h2.773c.018 0 .04-.001.062-.001.36 0 .706.063 1.026.179l-.021-.007c.295.108.546.276.748.489l.001.001c.175.223.3.493.354.789l.002.011c.025.146.04.314.04.486 0 .196-.019.387-.055.573l.003-.019c-.036.179-.083.335-.142.485l.007-.019q-.086.221-.184.417-.122.196-.27.393c-.096.129-.201.242-.317.343l-.003.002zm4.172.589.565-2.822c.024-.107.038-.229.038-.355 0-.026-.001-.052-.002-.078v.004c-.001-.109-.043-.208-.111-.283-.069-.06-.151-.106-.241-.134l-.005-.001c-.125-.04-.269-.062-.418-.062-.017 0-.034 0-.051.001h.002-1.126l-.736 3.73h-1.423l1.28-6.48h1.423l-.343 1.767h1.28c.022 0 .047-.001.073-.001.331 0 .653.041.961.117l-.027-.006c.249.055.466.172.641.332l-.001-.001c.156.123.267.298.306.498l.001.005c.014.089.022.191.022.295 0 .17-.021.335-.062.492l.003-.014-.589 2.994zm7.902-2.184c-.04.181-.082.328-.132.473l.009-.031c-.054.159-.12.297-.201.425l.005-.008c-.069.155-.151.288-.248.408l.003-.004c-.098.122-.203.23-.317.329l-.003.003c-.131.119-.28.221-.442.301l-.011.005c-.141.068-.308.131-.482.179l-.021.005c-.172.062-.371.099-.579.099-.008 0-.016 0-.024 0h.001-1.972l-.343 1.959h-1.423l1.28-6.675h2.749c.022-.001.047-.001.073-.001.365 0 .716.063 1.041.18l-.022-.007c.287.104.529.272.718.488l.002.002c.19.222.325.497.378.799l.002.01c.022.131.035.281.035.435 0 .221-.026.435-.075.641l.004-.019zm-2.7-1.547h-.978l-.513 2.749h.856.052c.25 0 .496-.023.734-.066l-.025.004c.204-.036.386-.109.546-.212l-.006.003c.136-.122.25-.263.339-.421l.004-.008c.103-.188.18-.407.219-.638l.002-.012c.031-.129.048-.278.048-.431 0-.074-.004-.147-.012-.218l.001.009c-.014-.158-.072-.301-.161-.419l.001.002c-.116-.108-.255-.192-.409-.243l-.008-.002c-.186-.062-.399-.097-.621-.097-.023 0-.046 0-.068.001h.003zm-11.19 0h-.978l-.515 2.749h.858.052c.25 0 .496-.023.734-.066l-.025.004c.204-.036.386-.109.546-.212l-.006.003c.136-.122.25-.263.339-.421l.004-.008c.103-.188.18-.407.219-.638l.002-.012c.031-.129.048-.278.048-.431 0-.074-.004-.147-.012-.218l.001.009c-.014-.158-.072-.301-.161-.419l.001.002c-.116-.108-.255-.192-.409-.243l-.008-.002c-.186-.062-.399-.097-.621-.097-.023 0-.046 0-.068.001h.003z" fill="#ffffff" class="color000000 svgShape"></path>
                            </svg>

                        </div>
                        <h4 class="text-white mt-20">Php</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Offer area end here -->

    <!-- Brand area start here -->
    <!-- <div class="brand-area">
            <div class="container">
                <div class="brand__wrp">
                    <div class="brand__shape">
                        <img src="assets-new/images/shape/brand-shape.png" alt="">
                    </div>
                    <div class="swiper brand__slider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="brand__image image">
                                    <img src="assets-new/images/brand/brand-image1.png" alt="image">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand__image image">
                                    <img src="assets-new/images/brand/brand-image2.png" alt="image">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand__image image">
                                    <img src="assets-new/images/brand/brand-image3.png" alt="image">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand__image image">
                                    <img src="assets-new/images/brand/brand-image4.png" alt="image">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand__image image">
                                    <img src="assets-new/images/brand/brand-image5.png" alt="image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- Brand area end here -->

    <!-- Process area start here -->
    <section class="process-area pt-50 pb-50">
        <div class="container">
            <div class="section-header text-center mb-40">
                <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                    Work Process
                </h5>
                <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">Our Development Process
                </h2>
            </div>
            <div class="row g-4">
                @if($OurDevelopmentProcess)
                @foreach($OurDevelopmentProcess as $process)
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="process__item mb-100">
                        <div class="process-arry bobble__animation">
                            <img src="assets-new/images/process/process-arry.png" alt="arry-icon">
                        </div>
                        <div class="process__image">
                            <img src="{{$process->image}}" alt="image">
                            <span class="process-number">1</span>
                        </div>
                        <div class="process__content">
                            <h4 class="mt-25 mb-10">{{$process->heading}}</h4>
                            <p>{!! $process->content !!}</p>
                        </div>
                    </div>
                </div>
@endforeach
                @endif
                <!-- <div class="col-lg-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="process__item mb-100">
                        <div class="process-arry bobble__animation">
                            <img src="assets-new/images/process/process-arry.png" alt="arry-icon">
                        </div>
                        <div class="process__image">
                            <img src="assets-new/images/process/process-image2.png" alt="image">
                            <span class="process-number">2</span>
                        </div>
                        <div class="process__content">
                            <h4 class="mt-25 mb-10">
                                Design & Prototyping
                            </h4>
                            <p>In a free hour, when our power of choice is untrammelled and when nothing prevents
                                dolor
                                sit amet, consectetur</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="process__item">
                        <div class="process__image">
                            <img src="assets-new/images/process/process-image3.png" alt="image">
                            <span class="process-number">3</span>
                        </div>
                        <div class="process__content">
                            <h4 class="mt-25 mb-10">
                                Finial Solution
                            </h4>
                            <p>In a free hour, when our power of choice is untrammelled and when nothing prevents
                                dolor
                                sit amet, consectetur</p>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!-- Process area end here -->
<!-- benifit start here -->
<section class="process-area bg-benifit pt-50 pb-50">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                    <div class="section-header pe-lg-5">
                        <h5 class="wow text-dark fadeInUp pb-1" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                            Benefits
                        </h5>
                        <h2 class="wow fadeInUp text-primary" data-wow-delay="200ms" data-wow-duration="1500ms">Your Benefits
                            with Us
                        </h2>
                        <p class="mt10">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <p class="mt10">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <a href="{{url('contactus')}}" class="btn-one mt-4">Contact Us <i class="fa-regular fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <div class="col-md-12 col-lg-8">
                    <div class="row">
                    @if($YourBenefitswithUs)
    @foreach($YourBenefitswithUs as $benefit)
        <div class="col-md-6 mb-4">
            <div class="card benifit-card position-relative h-100">
                <img src="{{ $benefit->image }}" class="img-icon">
                <h4 class="fw-bold mb15">{{ $benefit->heading }}</h4>

                <!-- Shortened text (Initially visible) -->
                <p class="p-color short-text">
                    {{ \Illuminate\Support\Str::limit(strip_tags($benefit->content), 150, '...') }}
                </p>

                <!-- Full text (Hidden initially) -->
                <p class="p-color full-text d-none">
                    {{ strip_tags($benefit->content) }}
                </p>

                <!-- Read More / Read Less Button -->
                <span class="read-more-btn" style="cursor: pointer; color: blue;">Read More <i class="fa fa-arrow-right"></i></span>

            </div>
        </div>
    @endforeach
@endif

                        <!-- <div class="col-md-6 mb-4">
                            <div class="card benifit-card position-relative h-100">
                                <img src="assets-new/images/icon/mvp.png" class="img-icon">

                                <h4 class="fw-bold mb15">MVP within two weeks</h4>
                                <p class="p-color">Our expert team leverages agile methodologies to create a fully
                                    functional (MVP) that is not only with precision but also scalable. </p>
                                <span class="read-more-btn">Read More <i class="fa-regular fa-arrow-right-long"></i></span>
                                <span class="number-span">2</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="card benifit-card position-relative h-100">
                                <img src="assets-new/images/icon/startup.png" class="img-icon">

                                <h4 class="fw-bold mb15">Kick start development</h4>
                                <p class="p-color">With Kick start Development our dedicated team takes immediate action to set up essential infrastructure, develop core features that enable the clients to see progress within a few days. </p>
                                <span class="read-more-btn">Read More <i class="fa-regular fa-arrow-right-long"></i></span>
                                <span class="number-span">3</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card benifit-card position-relative h-100">
                                <img src="assets-new/images/icon/24-hours.png" class="img-icon">

                                <h4 class="fw-bold mb15">24/7 Tech support</h4>
                                <p class="p-color">SoftwareLab vigorous support team is available at any hour, ready to address technical issues. This continuous, real-time support helps businesses avoid costly downtime and maintain a seamless user experience for their customers. </p>
                                <span class="read-more-btn">Read More <i class="fa-regular fa-arrow-right-long"></i></span>
                                <span class="number-span">4</span>
                            </div>
                        </div> -->


                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- benifit area end here -->



    <!-- Testimonial area start here -->
    <section class="testimonial-area bg-image pt-50 pb-50" data-background="assets-new/images/bg/testimonial-bg.png">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="talk-us__item">
                        <div class="section-header mb-30">
                            <h5 class="text-white">
                                <svg width="28" height="12" viewBox="0 0 28 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.75" y="0.75" width="18.5" height="10.5" rx="5.25" stroke="white"
                                        stroke-width="1.5" />
                                    <rect x="8" width="20" height="12" rx="6" fill="white" />
                                </svg>
                                TALK TO US
                            </h5>
                            <h2 class="text-white">How May We Help You!</h2>
                        </div>
                        <form action="contact" method="post" id="ontact-form">
                        @csrf
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="name">Your name*</label>
                                    <input type="text" id="name" name="name" placeholder="Enter name" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="email">Your Email*</label>
                                    <input type="email" id="email"  name="email" placeholder="info@example.com" required>
                                </div>
                                <div class="col-sm-12">
                                    <label for="number">Your Phone*</label>
                                    <input type="text" id="number" name="mobile" placeholder="+1253 457 7840" >
                                </div>
                                <div class="col-12">
                                    <label for="massage">Message*</label>
                                    <textarea id="massage" name="message"  placeholder="Write Message"></textarea>
                                </div>
                            </div>
                            <button type="submit">Sand Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 ps-2 ps-lg-5">
                    <div class="section-header mb-40">
                        <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                            CLIENTS REVIEW
                        </h5>
                        <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">What They Say
                            About Our</h2>
                        <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">It is a long
                            established fact that a reader will be distracted the readable content
                            of a page when looking at layout the
                            point of using lorem the is Ipsum less normal distribution of letters.</p>
                    </div>
                    <div class="swiper testimonial__slider wow fadeInDown" data-wow-delay="00ms"
                        data-wow-duration="1500ms">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial__item">
                                    <svg class="coma" width="50" height="37" viewBox="0 0 50 37" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 0V37L18.75 18.5V0H0ZM31.25 0V37L50 18.5V0H31.25Z"
                                            fill="#3C72FC" />
                                    </svg>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="assets-new/images/testimonial/testimonial-image1.png" alt="image">
                                        <div class="testi-info">
                                            <h4>Suborna Tarchera</h4>
                                            <p>Web Developer</p>
                                            <div class="star mt-1">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star disable"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-30">“ Consectetur adipiscing elit. Integer nunc viverra laoreet est
                                        the is
                                        porta pretium
                                        metus aliquam eget maecenas porta
                                        is nunc viverra Aenean pulvinar maximus leo ”</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial__item">
                                    <svg class="coma" width="50" height="37" viewBox="0 0 50 37" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 0V37L18.75 18.5V0H0ZM31.25 0V37L50 18.5V0H31.25Z"
                                            fill="#3C72FC" />
                                    </svg>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="assets-new/images/testimonial/testimonial-image2.png" alt="image">
                                        <div class="testi-info">
                                            <h4>Alex Rony</h4>
                                            <p>Web Designer</p>
                                            <div class="star mt-1">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star disable"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-30">“ Consectetur adipiscing elit. Integer nunc viverra laoreet est
                                        the is
                                        porta pretium
                                        metus aliquam eget maecenas porta
                                        is nunc viverra Aenean pulvinar maximus leo ”</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial__arry-btn mt-40 wow fadeInDown" data-wow-delay="200ms"
                        data-wow-duration="1500ms">
                        <button class="arry-prev testimonial__arry-prev"><i
                                class="fa-light fa-chevron-left"></i></button>
                        <button class="arry-next testimonial__arry-next active"><i
                                class="fa-light fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial area end here -->

     <!-- Counter area start here -->
        <section class="counter-area py-5">
            <div class="container">
                <div class="counter__wrp gradient-bg">
                    <div class="counter__shape wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <img src="assets-new/images/shape/counnter-bg-shape.png" alt="shape">
                    </div>
                    <div class="counter__item wow bounceInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
                        <img src="assets-new/images/icon/counter-icon1.png" alt="icon" class="counter-icon">
                        <div class="content">
                            <h3><span class="count">6,561</span>+</h3>
                            <p class="text-white">Satisfied Clients</p>
                        </div>
                    </div>
                    <div class="counter__item wow bounceInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                        <img src="assets-new/images/icon/counter-icon2.png" alt="icon" class="counter-icon">
                        <div class="content">
                            <h3><span class="count">600</span>+</h3>
                            <p class="text-white">Finished Projects</p>
                        </div>
                    </div>
                    <div class="counter__item wow bounceInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
                        <img src="assets-new/images/icon/counter-icon3.png" alt="icon" class="counter-icon">
                        <div class="content">
                            <h3><span class="count">250</span>+</h3>
                            <p class="text-white">Skilled Experts</p>
                        </div>
                    </div>
                    <div class="counter__item wow bounceInUp" data-wow-delay="800ms" data-wow-duration="1000ms">
                        <img src="assets-new/images/icon/counter-icon4.png" alt="icon" class="counter-icon">
                        <div class="content">
                            <h3><span class="count">590</span>+</h3>
                            <p class="text-white">Media Posts</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- Counter area end here -->

    
</main>


<script>
    document.querySelectorAll('.read-more-btn').forEach(button => {
        button.addEventListener('click', () => {
            const card = button.closest('.benifit-card');
            const shortText = card.querySelector('.short-text');
            const fullText = card.querySelector('.full-text');

            if (fullText.classList.contains('d-none')) {
                // Show full text, hide short text
                shortText.classList.add('d-none');
                fullText.classList.remove('d-none');
                button.innerHTML = 'Read Less <i class="fa fa-arrow-up"></i>';
            } else {
                // Show short text, hide full text
                shortText.classList.remove('d-none');
                fullText.classList.add('d-none');
                button.innerHTML = 'Read More <i class="fa fa-arrow-right"></i>';
            }
        });
    });
</script>




@stop