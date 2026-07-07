@extends('web.layouts.main')
@section('content')
@section('title', 'About Page')


<main>
        <!-- Page banner area start here -->
        <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
            data-background="assets-new/images/banner/banner-inner-page.jpg">
            <!-- <div class="shape2 wow slideInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                <img src="assets-new/images/banner/inner-banner-shape2.png" alt="shape">
            </div>
            <div class="shape1 wow slideInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <img src="assets-new/images/banner/inner-banner-shape1.png" alt="shape">
            </div> -->
            <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <img class="sway__animationX" src="assets-new/images/banner/inner-banner-shape3.png" alt="shape">
            </div>
            <div class="container">
                <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">About Us</h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <a href="index-2.html">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>About
                        Us</span>
                </div>
            </div>
        </section>
        <!-- Page banner area end here -->

        <!-- About area start here -->
        <section class="about-two-area  sub-bg pt-50 pb50">
         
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
                                <img src="assets-new/images/about/about-two-image1.png" alt="image">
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
                            <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">{{$aboutUs[0]->heading}}</h2>
                            <!-- <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">SoftwareLab
                                address the ever evolving changes and needs of modern business and provide solutions
                                through innovative software and customised mobile applications to various industries
                                such as educational healthcare, travel, manufacturing etc. We believe that the right
                                technology has the power to transform the business. We understand the problems and seek
                                solutions in technology. We are committed to show the potential of modern technology to
                                enhance the business experience to our clients.</p>
                            <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">SoftwareLab
                                address the ever evolving changes and needs of modern business and provide solutions
                                through innovative software and customised mobile applications to various industries
                                such as educational healthcare, travel, manufacturing etc.</p> -->
                        </div>
                        <div class="about-two__right-item wow fadeInDown" data-wow-delay="200ms"
                            data-wow-duration="1500ms">
                            {!! $aboutUs[0]->content !!}
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- About area end here -->



@if(isset($aboutUs[1]) || isset($aboutUs[2]))
        <!-- Mission ans vision start here -->
        <section class="pt-40 pb-40">
            <div class="container">
                <div class="row">

                @if(isset($aboutUs[1]))
                    <div class="col-md-6 mb-md-0 mb-5" id="ourMission">
                        <div class="d-flex gap-3 align-items-center mb-2">
                            <img src="assets-new/images/icon/mission.png" alt="icon" class="icon-vm">
                            <h3 class="fw-700">{{$aboutUs[1]->heading}}</h3>
                        </div>
                        <div>
                            <p>{!! $aboutUs[1]->content !!}</p>
                        </div>

                    </div>
                    @endif
                    @if(isset($aboutUs[2]))
                    <div class="col-md-6 mb-0" id="ourVision">
                        <div class="d-flex gap-3 align-items-center mb-2">
                            <img src="assets-new/images/icon/vision.png" alt="icon" class="icon-vm">
                            <h3 class="fw-700">{{$aboutUs[2]->heading}}</h3>
                        </div>
                        <div>
                            <p>{!! $aboutUs[2]->content !!}</p>
                        </div>

                    </div>
                    @endif
                </div>
            </div>
        </section>
        <!-- mission and vision area end here -->

        @endif
    </main>

@stop