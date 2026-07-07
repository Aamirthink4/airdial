@extends('web.layouts.main')
@section('content')
@section('title', 'blog Page')

<!-- Breadcrumb -->
<main>
    <!-- Page banner area start here -->
    <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
        data-background="assets-new/images/banner/img-contact.jpg">

        <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
            <img class="sway__animationX" src="{{ asset('assets-new/images/banner/inner-banner-shape3.png') }}" alt="shape">
        </div>
        <div class="container">
            <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Blog</h2>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>Blog
                    Us</span>
            </div>
        </div>
    </section>
    <main class="py-5">
        <div class="container">
            <div class="mb-4 text-center">

                <p class="text-muted mb-0">Discover our latest articles and stories.</p>
            </div>

            <div class="row justify-content-end mb-3">
                <div class="col-md-3">
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search blog..."
                                value="{{ request('search') }}">
                            <button class="btn btn-primary px-3">Go</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row g-4">
                @forelse($blogs as $blog)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card blog-card h-100 shadow-sm">

                        {{-- Blog Image --}}
                        <img
                            src="{{ asset($blog->image) }}"
                            class="card-img-top"
                            alt="{{ $blog->title }}" />

                        <div class="card-body d-flex flex-column">

                            {{-- Title --}}
                            <h5 class="card-title">{{ $blog->title }}</h5>

                            {{-- Short Description --}}
                            <p class="card-text">
                                {{ Str::limit($blog->short_description, 120) }}
                            </p>

                            {{-- Read More --}}
                            <a href="{{ route('web.blog-details', $blog->slug) }}" class="btn btn-primary mt-auto">
                                Read More
                            </a>

                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>No blogs found.</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>
</main>
@stop