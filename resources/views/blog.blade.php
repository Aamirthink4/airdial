@extends('layouts.main')

@section('content')
<!-- Breadcrumb -->
<nav class="container pt-5 mt-lg-4" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a href="/"><i class="bx bx-home-alt fs-lg me-1"></i>Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="/blogs">Blog</a>
          </li>
          
        </ol> 
      </nav>


      <!-- Post title + Meta  -->
      <section class="container mt-4 pt-2 pb-3">
        <h1 class="pb-3" style="max-width: 970px;">{{$blog->title}}</h1>
        <div class="d-flex flex-md-row flex-column align-items-md-center justify-content-md-between mb-3">
          <div class="d-flex align-items-center flex-wrap text-muted mb-md-0 mb-4">
            <div class="fs-xs border-end pe-3 me-3 mb-2">
              <span class="badge bg-faded-primary text-primary fs-base">Technology</span>
            </div>
            <div class="fs-sm border-end pe-3 me-3 mb-2">12 hours ago</div>
            <div class="d-flex mb-2">
              <!--<div class="d-flex align-items-center me-3">
                <i class="bx bx-like fs-base me-1"></i>
                <span class="fs-sm">8</span>
              </div>
              <div class="d-flex align-items-center me-3">
                <i class="bx bx-comment fs-base me-1"></i>
                <span class="fs-sm">4</span>
              </div>-->
              <div class="d-flex align-items-center">
                <i class="bx bx-share-alt fs-base me-1"></i>
                <span class="fs-sm">2</span>
              </div>
            </div>
          </div>
          <!--<div class="d-flex align-items-center position-relative ps-md-3 pe-lg-5 mb-2">
            <img src="assets/img/avatar/39.jpg" class="rounded-circle" width="60" alt="Avatar">
            <div class="ps-3">
              <h6 class="mb-1">Author</h6>
              <a href="#" class="fw-semibold stretched-link">Albert Flores</a>
            </div>
          </div>-->
        </div>
      </section>


      <!-- Post image (parallax) -->
      <div class="jarallax mb-lg-5 mb-4 container" data-jarallax data-speed="0.35" style="height: 36.45vw; min-height: 300px; max-height: 350px; ">
        <div class="jarallax-img" style="background-image: url(/storage/{{$blog->image}});"></div>
      </div>


      <!-- Post content + Sharing -->
      <section class="container mb-5 pt-4 pb-2 py-mg-4">
        <div class="row gy-4">

          <!-- Content -->
          <div class="col-lg-9">
            {!! $blog->content !!}
          </div>

          <!-- Sharing -->
          <div class="col-lg-3 position-relative">
            <div class="sticky-top ms-xl-5 ms-lg-4 ps-xxl-4" style="top: 105px !important;">
              <span class="d-block mb-3">5 min read</span>
              <h6>Share this post:</h6>
              <div class="mb-4 pb-lg-3">
				  <a href="#" class="btn btn-icon btn-secondary btn-linkedin me-2 mb-2" aria-label="LinkedIn" id="linkedinShare">
					<i class="bx bxl-linkedin"></i>
				  </a>
				  <a href="#" class="btn btn-icon btn-secondary btn-facebook me-2 mb-2" aria-label="Facebook" id="facebookShare">
					<i class="bx bxl-facebook"></i>
				  </a>
				  <a href="#" class="btn btn-icon btn-secondary btn-twitter me-2 mb-2" aria-label="Twitter" id="twitterShare">
					<i class="bx bxl-twitter"></i>
				  </a>
				  
				</div>
              
            </div>
          </div>
        </div>
      </section>


      
@stop

@section('scripts')
<script>
  // Function to share current page or specific URL
  function shareOnSocial(platform, url) {
    let shareUrl = '';
    const pageUrl = encodeURIComponent(window.location.href); // Current page URL
    const pageTitle = encodeURIComponent(document.title); // Page title

    switch (platform) {
      case 'linkedin':
        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url || pageUrl}`;
        break;
      case 'facebook':
        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url || pageUrl}`;
        break;
      case 'twitter':
        shareUrl = `https://twitter.com/intent/tweet?url=${url || pageUrl}&text=${pageTitle}`;
        break;
      case 'instagram':
        alert('Instagram does not support direct sharing via URL. Please share manually.');
        return;
    }
    window.open(shareUrl, '_blank');
  }

  // Adding event listeners to the buttons
  document.getElementById('linkedinShare').addEventListener('click', function (e) {
    e.preventDefault();
    shareOnSocial('linkedin');
  });

  document.getElementById('facebookShare').addEventListener('click', function (e) {
    e.preventDefault();
    shareOnSocial('facebook');
  });

  document.getElementById('twitterShare').addEventListener('click', function (e) {
    e.preventDefault();
    shareOnSocial('twitter');
  });

  document.getElementById('instagramShare').addEventListener('click', function (e) {
    e.preventDefault();
    shareOnSocial('instagram');
  });
</script>
@stop