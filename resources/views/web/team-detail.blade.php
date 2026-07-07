@extends('web.layouts.main')
@section('content')
<style>
    .banner-team {
        background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('assets/images/team-banner.jpg');
        background-size: cover;
        background-position: center;
        width: 100%;
        height: 300px;
    }
    .img-team-member{
        width:100%;
        height: 400px;
        object-fit: cover;
    }
    .team-name{
        font-size: 30px;
        font-weight: 700;
    }
   
</style>


  <!-- Page banner area start here -->
  <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
        data-background="default/banner/path.jpg">
        <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
            <img class="sway__animationX" src="assets-new/images/banner/inner-banner-shape3.png" alt="shape">
        </div>
        <div class="container">
            <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Team</h2>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>Team Member</span>
            </div>
        </div>
    </section>

<div class="container py-5">
    <div class="row">
        
        <div class="col-md-5 col-lg-4 mb-4">
            <div class="team-img"><img src="{{ asset('storage/' . $member->image) }}" alt="Team" class="img-team-member rounded"></div>
        </div>
        <div class="col-md-7 col-lg-8">
           <div class="ps-lg-4">
           <h2 class="team-name">{{$member->name}}</h2>
           <p class="text-muted mb-4">{{$member->role}}</p>
           <p>{{$member->description}}</p>
           </div>
        </div>
    </div>

</div>
</div>

@stop