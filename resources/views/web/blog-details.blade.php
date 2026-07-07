@extends('web.layouts.main')

@section('title', $blog->title)

@section('content')

<!-- Banner -->
<section class="banner__inner-page pt-100 pb-100"
    style="background: url('{{ asset('assets-new/images/banner/img-contact.jpg') }}') center/cover no-repeat;">

    <div class="container">
        <h2>Blog</h2>
        <div class="breadcrumb-list">
            <a href="{{ url('/') }}">Home</a>
            <span>
                <i class="fa-regular fa-angles-right mx-2"></i>
                Blog Details
            </span>
        </div>
    </div>
</section>

<!-- BLOG DETAILS -->
<main class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- LEFT CONTENT -->
            <div class="col-12 col-md-9">

                <article class="card shadow-sm">

                    <!-- IMAGE -->
                    <img
                        src="{{ asset($blog->image) }}"
                        class="card-img-top blog-main-img"
                        alt="{{ $blog->title }}" />

                    <div class="card-body">

                        <!-- TITLE -->
                        <h1 class="card-title mb-3">
                            {{ $blog->title }}
                        </h1>

                        <!-- META -->
                        <p class="text-muted mb-4">
                            Posted on
                            {{ \Carbon\Carbon::parse($blog->publish_date)->format('d M Y') }}
                            · Category:
                            {{ $blog->category->title ?? '' }}
                        </p>

                        <!-- CONTENT -->
                        <div class="blog-content">
                            {!! $blog->content !!}
                        </div>

                    </div>

                </article>

            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="col-12 col-md-3">

                <!-- SEARCH -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <h5 class="mb-3">Search</h5>

                        <form method="GET" action="{{ url()->current() }}">
                            <div class="input-group">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search blog..."
                                    value="{{ request('search') }}">
                                <button class="btn btn-primary">Go</button>
                            </div>
                        </form>

                    </div>
                </div>

                <!-- CATEGORIES -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <h5 class="mb-3">Categories</h5>

                        <ul class="list-group list-group-flush">
                            @foreach($categories as $cat)
                            <li class="list-group-item px-0">
                                <a href="#">
                                    {{ $cat->title }}
                                </a>
                            </li>
                            @endforeach
                        </ul>

                    </div>
                </div>

                <!-- LATEST BLOGS -->
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h5 class="mb-3">Latest Blogs</h5>

                        <div class="d-flex flex-column gap-2">

                            @forelse($latestBlogs as $item)
                            <a href="{{ route('web.blog-details', $item->slug) }}">
                                {{ $item->title }}
                            </a>
                            @empty
                            <p>No blogs found</p>
                            @endforelse

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</main>

@endsection


@section('scripts')
<script>
    // SHARE FUNCTION
    function shareOnSocial(platform) {
        const pageUrl = encodeURIComponent(window.location.href);
        const pageTitle = encodeURIComponent(document.title);

        let shareUrl = '';

        if (platform === 'linkedin') {
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${pageUrl}`;
        }

        if (platform === 'facebook') {
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`;
        }

        if (platform === 'twitter') {
            shareUrl = `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`;
        }

        window.open(shareUrl, '_blank');
    }

    // OPTIONAL BUTTONS (if you add)
    document.getElementById('linkedinShare')?.addEventListener('click', () => shareOnSocial('linkedin'));
    document.getElementById('facebookShare')?.addEventListener('click', () => shareOnSocial('facebook'));
    document.getElementById('twitterShare')?.addEventListener('click', () => shareOnSocial('twitter'));
</script>
@endsection