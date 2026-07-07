@extends('layouts.main')
@section('content')
      <!-- Hero + animations -->
    @section('title', 'Home Page')
    <section id="hero" class="hero section light-background">

      <div class="container pt-5">
        <div class="row gy-4">
          <div class="col-lg-6 order-0 order-lg-0 d-flex flex-column justify-content-center aos-init aos-animate" data-aos="zoom-out">
            <h1>{{ $settings['brand_name_prefix'] }}<span>{{$settings['brand_name']}}</span></h1>
            <h5 style="color:#b8bbd7">{{$settings['brand_tagline']}}</h5>
            <!-- <div class="d-flex">
              <a href="#about" class="btn-get-started">Get Started</a>
              <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
            </div> -->
          </div>

          <div class="col-lg-5 offset-xl-1">
            <div class="position-relative ms-xl-0 ms-lg-4">
              <div class="position-absolute top-50 start-50 translate-middle ratio ratio-1x1" style="width: 100%; max-width: 49.75rem;">
                <div class="p-md-0 p-5">
                  <img src="/assets/img/landing/software-agency-3/hero-bg.png" alt="Shape" class="hero-animation-spin p-md-0 p-5">
                </div>
              </div>
              <div class="position-relative row row-cols-sm-2 row-cols-1 gx-xl-4 gx-lg-3 gx-md-4 gx-3">
                <div class="col">
                  @php 
                     $needs = json_decode($settings['developer_needs']);
                  @endphp

                   <div class="d-sm-grid d-flex gap-xl-4 gap-lg-3 gap-md-4 gap-sm-3 gap-2">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-3" style="min-height: 176px; backdrop-filter: blur(6px);">
                      <div class="p-xl-4 p-sm-3 p-2 fs-xl fw-semibold text-center">
                        <span class="hero-animation-fade text-primary">{{$needs[0]}}</span>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-3" style="min-height: 176px; backdrop-filter: blur(6px);">
                      <div class="p-xl-4 p-sm-3 p-2 fs-xl fw-semibold text-center">
                        <span class="hero-animation-fade hero-animation-delay-2 text-primary">{{$needs[1]}}</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col mt-sm-5 mt-2 pt-sm-5">
                  <div class="d-sm-grid d-flex gap-xl-4 gap-lg-3 gap-md-4 gap-sm-3 gap-2">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-3" style="min-height: 176px; backdrop-filter: blur(6px);">
                      <div class="p-xl-4 p-sm-3 p-2 fs-xl fw-semibold text-center">
                        <span class="hero-animation-fade hero-animation-delay-1 text-primary">{{$needs[2]}}</span>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-3" style="min-height: 176px; backdrop-filter: blur(6px);">
                      <div class="p-xl-4 p-sm-3 p-2 fs-xl fw-semibold text-center">
                        <span class="hero-animation-fade hero-animation-delay-3 text-primary">{{$needs[3]}}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </section>

    @foreach($sections as $section)
        {!! $section->content !!}
    @endforeach

      

@stop