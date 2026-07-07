@extends('web.layouts.main')

@section('title', html_entity_decode($page->meta_title ?? $page->title))
@section('meta_description', html_entity_decode($page->meta_description))
@section('canonical_url', url($page->canonical_url))

{{-- OG TAGS --}}
{{-- @section('og_title', $page->og_title ?? $page->meta_title ?? $page->title)
@section('og_description', $page->og_description ?? $page->meta_description ?? Str::limit(strip_tags($page->content), 150))
@section('og_url', url()->current())

@section('og_image',
    $page->og_image
        ? asset('storage/'.$page->og_image)
        : ($page->image
            ? asset('storage/'.$page->image)
            : asset('assets-new/images/logo/logo.png'))
) --}}

{{-- TWITTER TAGS --}}
{{-- @section('twitter_title', $page->twitter_title ?? $page->og_title ?? $page->meta_title ?? $page->title)
@section('twitter_description', $page->twitter_description ?? $page->og_description ?? $page->meta_description ?? Str::limit(strip_tags($page->content), 150))
@section('twitter_image',
    $page->twitter_image
        ? asset('storage/'.$page->twitter_image)
        : ($page->og_image
            ? asset('storage/'.$page->og_image)
            : ($page->image
                ? asset('storage/'.$page->image)
                : asset('assets-new/images/logo/logo.png')))
) --}}

@section('content')

<main>

    <!-- Page banner area start here -->
    <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
        data-background="{{ asset('storage/'.$page->image ?? 'default/banner/path.jpg') }}">
        <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
            <img class="sway__animationX" src="assets-new/images/banner/inner-banner-shape3.png" alt="shape">
        </div>
        <div class="container">
            <h1 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">{{ $page->title }}</h1>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>{{ $page->title }}</span>
            </div>
        </div>
    </section>
    <!-- Page banner area end here -->

    <!-- Dynamic Page Content -->
    
    <div class="container py-5">
    <?php /*
        
        <div class="col-md-12 mb-4">
            <div class="image hideTeam">
            <img src="{{ $page->top_image && file_exists(storage_path('app/public/'.$page->top_image)) 
                ? asset('storage/'.$page->top_image) 
                : asset('assets-new/images/case/case-details-image1.jpg') }}" 
            alt="image" 
            class="project-serve">

            </div>
        </div>

        */
        ?>

        {!! $page->content !!}

        <div class="row g-4 mt-10 hideTeam">
            <div class="col-md-6">
                <div class="image ">
                    
                    <img src="{{ $page->bottom_image1 && file_exists(storage_path('app/public/'.$page->bottom_image1)) 
                        ? asset('storage/'.$page->bottom_image1) 
                        : asset('assets-new/images/case/case-details-image1.jpg') }}" 
                    alt="image" 
                    class="project-serve">
                </div>
            </div>
            <div class="col-md-6">
                <div class="image">
                    
                    <img src="{{ $page->bottom_image2 && file_exists(storage_path('app/public/'.$page->bottom_image2)) 
                        ? asset('storage/'.$page->bottom_image2) 
                        : asset('assets-new/images/case/case-details-image2.jpg') }}" 
                    alt="image" 
                    class="project-serve">
                </div>
            </div>
        </div>



    </div>
</main>


<script>
    document.addEventListener("DOMContentLoaded", function () {
    if (window.location.href.includes("management-team")) {
        let hideElements = document.querySelectorAll(".hideTeam");
        hideElements.forEach(element => {
            element.style.display = "none";
        });
    }
});

</script>
@endsection