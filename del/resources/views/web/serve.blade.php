@extends('web.layouts.main')
@section('content')
@section('title', 'serve Page')

<main>
        <!-- Page banner area start here -->
        <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
            data-background="assets-new/images/banner/serve-bg.png">
            <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <img class="sway__animationX" src="assets-new/images/banner/inner-banner-shape3.png" alt="shape">
            </div>
            <div class="container">
                <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Industries We Serve</h2>
                <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <a href="index-2.html">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>Serve
                        Us</span>
                </div>
            </div>
        </section>
        <!-- Page banner area end here -->
        <section class="case-area pt-80 pb-80">
            <div class="container">
                <div class="row g-4">

                    @if($industries)
                        @foreach($industries as $industry)    
                        <div class="col-xl-4 col-lg-6 col-md-6">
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
        </section>
    </main>

@stop