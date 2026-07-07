@extends('web.layouts.main')
@section('content')
@section('title', 'service Page')

<main>
    <!-- Page banner area start here -->
    <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
        data-background="assets-new/images/banner/service-page-bg.jpg">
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
            <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">IT Services</h2>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="index-2.html">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>IT
                    Services</span>
            </div>
        </div>
    </section>
    <!-- Page banner area end here -->

    <!-- Service area start here -->
    <section class="service-inner-area pt-80 pb-80">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-two__item">
                        <div class="image">
                            <img src="assets-new/images/service/software-img.avif" alt="image">
                        </div>
                        <div class="service-two__content">
                            <div class="icon">
                                <img src="assets-new/images/icon/service-two-icon3.png" alt="icon">
                            </div>
                            <div class="shape"><img src="assets-new/images/shape/service-two-item-shape.png"
                                    alt="shape"></div>
                            <h4><a href="service-details.html" class="primary-hover">Software Development</a></h4>
                            <p>Our team specializes in developing customized software solutions for your business
                                needs. We use cutting-edge technologies to develop secure and high performing
                                software that enhance efficiency.</p>
                            <a class="read-more-btn" href="service-details.html">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-two__item">
                        <div class="image">
                            <img src="assets-new/images/service/app-img.avif" alt="image">
                        </div>
                        <div class="service-two__content">
                            <div class="icon">
                                <img src="assets-new/images/icon/service-two-icon2.png" alt="icon">
                            </div>
                            <div class="shape"><img src="assets-new/images/shape/service-two-item-shape.png"
                                    alt="shape"></div>
                            <h4><a href="service-details.html" class="primary-hover">App Development</a></h4>
                            <p>We develop mobile applications that are intuitive and specially designed to meet
                                specific needs of our clients. We craft user-friendly apps for androids and IOS and
                                cross-platform solutions and assure flawless services.</p>
                            <a class="read-more-btn" href="service-details.html">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-two__item">
                        <div class="image">
                            <img src="assets-new/images/service/support-img.avif" alt="image">
                        </div>
                        <div class="service-two__content">
                            <div class="icon">
                                <img src="assets-new/images/icon/service-two-icon6.png" alt="icon">
                            </div>
                            <div class="shape"><img src="assets-new/images/shape/service-two-item-shape.png"
                                    alt="shape"></div>
                            <h4><a href="service-details.html" class="primary-hover">Support & Maintenance</a></h4>
                            <p>We provide the best maintenance service and support to ensure that your applications
                                and software’s run flawlessly. Our hardworking team offers regular performance
                                improvements by time to time updates and fixing bugs. </p>
                            <a class="read-more-btn" href="service-details.html">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-two__item">
                        <div class="image">
                            <img src="assets-new/images/service/support-testing.jpg" alt="image">
                        </div>
                        <div class="service-two__content">
                            <div class="icon">
                                <img src="assets-new/images/icon/service-two-icon4.png" alt="icon">
                            </div>
                            <div class="shape"><img src="assets-new/images/shape/service-two-item-shape.png"
                                    alt="shape"></div>
                            <h4><a href="service-details.html" class="primary-hover">Software QA & Testing</a></h4>
                            <p>Quality is the core of our principle. We guarantee reliability and smooth
                                functionality for our products. Our software testing engineers and quality assurance
                                team ensure that our products are free of bugs, secure and deliver satisfactory
                                performance to our clients. </p>
                            <a class="read-more-btn" href="service-details.html">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Service area end here -->
</main>


@stop