@extends('web.layouts.main')
@section('content')
@section('title', 'About Airdial BPO Solutions - Noida Best BPO Company')

@section('meta_description', ' Learn how Airdial BPO helps global brands scale customer support with multilingual agents, quality monitoring, and 24/7 coverage. Request a quote today.')

@section('canonical_url', url('aboutus'))

{{-- Open Graph Tags --}}
@section('og_title', 'About Airdial BPO Solutions - Noida’s 24/7 Multilingual BPO & Call Centre')

@section('og_description', 'Learn about Airdial BPO Solutions - a Noida-based, 24/7 multilingual BPO delivering inbound & outbound call centre, live chat, WhatsApp, email and technical support to clients across USA, UK, UAE and Europe.')

@section('og_url', url()->current())

@section('og_image', asset('assets/img/contents/new-support.png'))

{{-- Twitter Tags --}}
@section('twitter_title', 'Multilingual BPO & Call Centre Services | Airdial BPO Solutions – Noida')
@section('twitter_description', '24/7 multilingual call centre & chat support for global brands – Airdial BPO Solutions, Noida .')
@section('twitter_image', asset('assets/img/contents/new-support.png'))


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
            <h1 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">About Airdial BPO Solutions</h1>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>About Airdial BPO Solutions</span>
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
                            About Airdial BPO Solutions
                        </h5>
                        <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                            {{$aboutUs[0]->heading}}
                        </h2>
                    </div>
                    <div class="about-two__right-item wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1500ms">
                        {!! $aboutUs[0]->content !!}
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- About area end here -->



    @if(isset($aboutUs[1]) || isset($aboutUs[2]))
        <!-- Mission and Vision start -->
        <section class="pt-40 pb-40 mission-vision-area">
            <div class="container">
                <div class="row gx-5 gy-4">

                    @if(isset($aboutUs[1]))
                        <div class="col-md-12" id="ourMission">
                            <div class="mission-vision-box h-100">
                                <div class="d-flex gap-3 align-items-center mb-3">
                                    <img src="assets-new/images/icon/mission.png" alt="icon" class="icon-vm">
                                    <h2 class="fw-700 mb-0">{{$aboutUs[1]->heading}}</h2>
                                </div>
                                <div class="mission-vision-content">
                                    <p>{!! $aboutUs[1]->content !!}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(isset($aboutUs[2]))
                        <div class="col-md-12" id="ourVision">
                            <div class="mission-vision-box h-100">
                                <div class="d-flex gap-3 align-items-center mb-3">
                                    <img src="assets-new/images/icon/vision.png" alt="icon" class="icon-vm">
                                    <h2 class="fw-700 mb-0">{{$aboutUs[2]->heading}}</h2>
                                </div>
                                <div class="mission-vision-content">
                                    <p>{!! $aboutUs[2]->content !!}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </section>
    @endif
    <!-- Mission and Vision end -->
</main>

@stop