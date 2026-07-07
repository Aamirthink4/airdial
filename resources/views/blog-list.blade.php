@extends('layouts.main')

@section('content')
<!-- Breadcrumb -->
<nav class="container mt-5 pt-5" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 pt-5">
        <li class="breadcrumb-item">
        <a href="/"><i class="bx bx-home-alt fs-lg me-1"></i>Home</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Blogs</li>
    </ol>
    </nav>


    <!-- Page content -->
    <section class="container mt-4 mb-lg-5 pt-lg-2 pb-5">

    <!-- Page title + Layout switcher + Search form -->
    <div class="row align-items-end gy-3 mb-4 pb-lg-3 pb-1">
        <div class="col-lg-5 col-md-4">
        <h1 class="mb-2 mb-md-0">Blog List</h1>
        </div>
        <div class="col-lg-7 col-md-8">
        
        </div>
    </div>

    <!-- Item -->
    @foreach($blogs as $blog)
        <article class="card border-0 shadow-sm overflow-hidden mb-4">
            <div class="row g-0">
            <div class="px-3 col-sm-4 position-relative bg-position-center bg-repeat-0 bg-size-cover" style="background-image: url(/storage/{{$blog->image}}); min-height: 15rem;">
                <a href="/blog/{{$blog->slug}}" class="position-absolute top-0 start-0 w-100 h-100" aria-label="Read more"></a>
                
            </div>
            <div class="col-sm-8">
                <div class="card-body">
               
                <h3 class="h4">
                    <a href="/blog/{{$blog->slug}}">{{$blog->title}}</a>
                </h3>
                <p>{{$blog->short_description}}</p>
                <hr class="my-4">
                <div class="d-flex align-items-center justify-content-between">
                    
                    <div class="d-flex align-items-center text-muted">
                    <!-- <div class="d-flex align-items-center me-3">
                        <i class="bx bx-like fs-lg me-1"></i>
                        <span class="fs-sm">8</span>
                    </div>
                    <div class="d-flex align-items-center me-3">
                        <i class="bx bx-comment fs-lg me-1"></i>
                        <span class="fs-sm">7</span>
                    </div> -->
                    <div class="d-flex align-items-center">
                        <span class="fs-sm text-muted border-start ps-3 ms-3">{{ $blog->created_at->format('M j, Y') }}</span>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </article>
    @endforeach


    <!-- Pagination -->
    {!! $blogs->links() !!}
    <!-- <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pt-lg-3 pt-1">
        <li class="page-item">
            <a href="#" class="page-link" aria-label="Previous page">
            <i class="bx bx-chevron-left mx-n1"></i>
            </a>
        </li>
        <li class="page-item disabled d-sm-none">
            <span class="page-link text-body">2 / 4</span>
        </li>
        <li class="page-item d-none d-sm-block">
            <a href="#" class="page-link">1</a>
        </li>
        <li class="page-item active d-none d-sm-block" aria-current="page">
            <span class="page-link">
            2
            <span class="visually-hidden">(current)</span>
            </span>
        </li>
        <li class="page-item d-none d-sm-block">
            <a href="#" class="page-link">3</a>
        </li>
        <li class="page-item d-none d-sm-block">
            <a href="#" class="page-link">4</a>
        </li>
        <li class="page-item">
            <a href="#" class="page-link" aria-label="Next page">
            <i class="bx bx-chevron-right mx-n1"></i>
            </a>
        </li>
        </ul>
    </nav> -->
    </section>
@stop