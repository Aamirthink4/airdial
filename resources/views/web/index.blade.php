@extends('web.layouts.main')

@section('content')
@section('title', 'Multilingual BPO & Call Centre Services | Airdial BPO Solutions')

@section('meta_description', 'We at Airdial delivers 24/7 inbound & outbound call center, live chat, WhatsApp, email, and technical support across USA, UK, UAE and Europe.')

@section('canonical_url', url('aboutus'))


{{-- Open Graph Tags --}}

@section('og_title', 'Multilingual BPO & Call Centre Services | Airdial BPO Solutions')

@section('og_description', 'Airdial BPO Solutions delivers 24/7 inbound & outbound call centre, live chat, WhatsApp, email & technical support across USA, UK, UAE and Europe.')

@section('og_url', url()->current())

@section('og_image', asset('assets-new/images/about/about-two-image1.png'))

{{-- Twitter Tags --}}
@section('twitter_title', 'Multilingual BPO & Call Centre Services | Airdial BPO Solutions – Noida')
@section('twitter_description', '24/7 multilingual call centre & chat support for global brands – Airdial BPO Solutions, Noida .')
@section('twitter_image', asset('assets/img/contents/new-support.png'))



<head>
  <!-- Schema Markup -->
   
    <script type="application/ld+json">
        {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Airdial BPO Solutions",
        "url": "https://airdial.in/",
        "logo": "https://airdial.in/assets-new/images/logo/logo.png",
        "image": "https://airdial.in/assets/img/contents/new-support.png",
        "description": "A Noida‐based business process outsourcing company specialising in inbound and outbound call centre, live chat, WhatsApp and email support for USA, UK, UAE and Europe.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "GF-3, A-202, Block- A",
            "addressLocality": "Noida",
            "addressRegion": "Uttar Pradesh",
            "postalCode": "201301",
            "addressCountry": "IN"
        },
        "areaServed": ["USA","UK","UAE","Europe"],
        "telephone": "+919355884426>",
        "email": "info@airdial.in",
        "alternateName": "Airdial",
        "services": [
            {"@type": "Service", "name": "Inbound Call Center Services"},
            {"@type": "Service", "name": "Outbound Call Center Services"},
            {"@type": "Service", "name": "Live Chat Support"},
            {"@type": "Service", "name": "WhatsApp Chat Support"},
            {"@type": "Service", "name": "Email Support"},
            {"@type": "Service", "name": "Technical Support"},
            {"@type": "Service", "name": "Telemarketing"},
            {"@type": "Service", "name": "Multilingual BPO Solutions"}
        ]
        }

    </script>
</head>
<main>
    <!-- Banner area start here -->
    <section class="banner-area">
        <div class="banner__line">
            <!--<img class="sway__animation" src="assets-new/images/banner/banner-line.png" alt="shape"> -->
        </div>
        <div class="swiper banner__slider">
            <div class="swiper-wrapper">
                @if($sliders)
                    @foreach($sliders as $slider)
                        <div class="swiper-slide">
                            <div class="slide-bg">
                                <img src="{{$slider->image}}" alt="Slider Image">
                            </div>

                            <div class="container">
                                <div class="banner__content">
                                    <h4 data-animation="" data-duration="" data-delay="" class="text-white mb-15">
                                        <svg class="me-1" width="40" height="16" viewBox="0 0 40 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect x="0.5" y="0.500183" width="25.6667" height="15" rx="7.5" stroke="white" />
                                            <rect x="13.3334" y="0.000183105" width="26.6667" height="16" rx="8" fill="white" />
                                        </svg>
                                        Welcome to Airdial
                                    </h4>
                                    <h2 data-animation="" data-duration="" data-delay="" class="text-white">{{$slider->heading}}
                                    </h2>
                                    <p data-animation="" data-duration="" data-delay="" class="mt-15">
                                        {!! $slider->content !!}
                                    </p>
                                    <a data-animation="" data-duration="" data-delay="" href="{{ url('contact-us') }}"
                                        class="btn-one mt-30">Contact Us <i class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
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
                    <h1 class="wow fadeInLeft text-dark" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                        What We OFFER
                    </h1>
                    <h2 class="wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                        Сustom BPO Solutions
                    </h2>
                </div>
                <a href="services" class="btn-one wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    View All Services <i class="fa-regular fa-arrow-right-long"></i>
                </a>
            </div>

            <div class="row g-4">
                @if($СustomSolutions)
                    @foreach($СustomSolutions as $custom)
                        <div class="col-lg-4 col-md-6">
                            <div class="service__item h-100 d-flex flex-column justify-content-between wow bounceInUp"
                                data-wow-delay="00ms" data-wow-duration="1000ms">

                                <div class="service-shape">
                                    <img src="assets-new/images/shape/service-item-shape.png" alt="shape">
                                </div>

                                <div class="service__icon mb-3">
                                    <img src="{{$custom->image}}" alt="icon">
                                </div>

                                <div class="flex-grow-1">
                                    <h3>{{$custom->heading}}</h3> 
                                    <p>{{$custom->content}}</p>
                                </div>

                                @if($custom->heading == 'International BPO Solutions')
                                    <a href="https://www.airdial.in/united-arab-emirates" class="stretched-link"></a>
                                @elseif($custom->heading == 'National BPO Solutions')
                                    <a href="https://airdial.in/inbound-call-center" class="stretched-link"></a>
                                @else
                                    <a href="https://airdial.in/multilingual-bpo-solutions" class="stretched-link"></a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Service area end here -->

    <!-- About area start here -->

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
                        <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                            {{$aboutUsFirst->heading}}
                        </h2>
                        <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                            {!! $aboutUsFirst->content !!}
                        </p>
                    </div>
                    <div class="about__info mt-30 wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1500ms">
                        <a href="aboutus" class="btn-one">Explore More <i
                                class="fa-regular fa-arrow-right-long"></i></a>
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
                        Our Clients
                    </h5>
                    <h2 class="wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                        Trusted By Leading Brands
                    </h2>
                </div>
                <a href="industry" class="btn-one wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    View All <i class="fa-regular fa-arrow-right-long"></i>
                </a>
            </div>
        </div>

        <div class="container">
            <div class="swiper case__slider">
                <div class="swiper-wrapper">
                    @if($industries)
                        @foreach($industries as $industry)
                            <div class="swiper-slide">
                                <div class="case__item position-relative overflow-hidden">
                                    <div class="case__image">
                                        <img src="{{ $industry->image ? asset('storage/' . $industry->image) : asset('default/banner/path.jpg') }}"
                                            alt="{{$industry->title}}" class="img-fluid w-100 h-100 object-fit-cover" />
                                    </div>
                                    <div class="case__content position-absolute start-0 bottom-0 w-100 p-3 bg-overlay">
                                        <h3 class="mb-0">
                                            <a href="{{$industry->slug}}" class="text-white primary-hover">
                                                {{$industry->title}}
                                            </a>
                                        </h3>
                                    </div>
                                    <a href="{{$industry->slug}}"
                                        class="case__btn position-absolute top-50 start-50 translate-middle">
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


    <!-- Process area start here -->
    <section class="process-area pt-50 pb-50">
        <div class="container">
            <div class="section-header text-center mb-40">
                <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <img class="me-1" src="assets-new/images/icon/section-title.png" alt="icon">
                    Work Process
                </h5>
                <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">Our BPO Process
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
                                    <!--<span class="process-number">1</span>-->

                                </div>
                                <div class="process__content">
                                    <h4 class="mt-25 mb-10">{{$process->heading}}</h4>
                                    <p>{!! $process->content !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    <!-- Process area end here -->

    <!-- benifit start here -->
    <!--<section class="process-area bg-benifit pt-50 pb-50">-->
    <!--    <div class="container">-->

    <!--        <div class="row align-items-center">-->
    <!--            <div class="col-md-12 col-lg-8">-->
    <!--                <div class="row">-->
    <!--                    @if($YourBenefitswithUs)-->
    <!--                        @foreach($YourBenefitswithUs as $benefit)-->
    <!--                            <div class="col-md-6 mb-4">-->
    <!--                                <div class="card benifit-card position-relative h-100">-->
    <!--                                    <img src="{{ $benefit->image }}" class="img-icon">-->
    <!--                                    <h4 class="fw-bold mb15">{{ $benefit->heading }}</h4>-->

                                        <!-- Shortened text (Initially visible) -->
    <!--                                    <p class="p-color short-text">-->
    <!--                                        {{ \Illuminate\Support\Str::limit(strip_tags($benefit->content), 150, '...') }}-->
    <!--                                    </p>-->

                                        <!-- Full text (Hidden initially) -->
    <!--                                    <p class="p-color full-text d-none">-->
    <!--                                        {{ strip_tags($benefit->content) }}-->
    <!--                                    </p>-->

                                        <!-- Read More / Read Less Button -->
    <!--                                    <span class="read-more-btn" style="cursor: pointer; color: blue;">Read More <i-->
    <!--                                            class="fa fa-arrow-right"></i></span>-->

    <!--                                </div>-->
    <!--                            </div>-->
    <!--                        @endforeach-->
    <!--                    @endif-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- benifit area end here -->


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




@endsection