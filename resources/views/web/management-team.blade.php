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



        .th-team {
        position: relative
    }

    .th-team .team-img {
        position: relative;
        overflow: hidden
    }

    .th-team .team-img img {
        width: 100%;
        height: 315px;
        object-fit: cover;
        -webkit-transition: 0.4s ease-in-out;
        transition: 0.4s ease-in-out
    }

    .th-team .team-desig {
        font-size: 16px;
        display: block;
        margin-bottom: -0.5em;
        -webkit-transition: 0.4s ease-in-out;
        transition: 0.4s ease-in-out;
        color: var(--theme-color)
    }

    .th-team .box-title {
        margin-bottom: 8px
    }

    .th-team:hover .team-img img {
        -webkit-transform: scale(1.08);
        -ms-transform: scale(1.08);
        transform: scale(1.08)
    }





    .team-grid {
        position: relative;
        z-index: 2;
        background-color: #fff;;
        box-shadow: 0px 4px 15px rgba(8,14,28,0.1);
        border-radius: 10px;
        text-align: center;
        padding: 20px;
        -webkit-transition: 0.4s ease-in-out;
        transition: 0.4s ease-in-out
    }

    .team-grid .team-img {
        border-radius: 10px;
        margin-bottom: 20px
    }

    .team-grid .team-desig {
        margin-bottom: 0
    }

    .team-grid:hover {
        background-color: #14234c;
    }
    .box-title a{
        color: #000;
        font-weight: 700;
    }

    .team-grid:hover .box-title {
        color: #fff !important;
    }

    .team-grid:hover .box-title a {
        color: #fff;
    }

    .team-grid:hover .team-desig {
        color: #fff;
    }

    .team-featured-img {
        border-radius: 10px;
        overflow: hidden
    }

    .team-featured-img img {
        width: 100%
    }
.img-team{
    height: 350px;
    object-fit: cover;
    object-position: top;
}

    </style>


    <!-- <div class="banner-team">

    </div> -->

     <!-- Page banner area start here -->
     <section class="banner__inner-page bg-image pt-100 pb-100 bg-image"
        data-background="default/banner/path.jpg">
        <div class="shape3 wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
            <img class="sway__animationX" src="assets-new/images/banner/inner-banner-shape3.png" alt="shape">
        </div>
        <div class="container">
            <h2 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Team</h2>
            <div class="breadcrumb-list wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}">Home</a><span><i class="fa-regular fa-angles-right mx-2"></i>Team Management</span>
            </div>
        </div>
    </section>

    <div class="container py-4">
        <div class="row">
            <!-- <h1 class="text-center fw-bold text-black  mb-3">Management Team</h1> -->

            @if($teams)
            @foreach($teams as $team)
            <!-- <div class="col-md-4 mb-4">
            <a href="{{ route('member.detail', ['id' => $team->id]) }}">
                <div class="th-team team-grid">
                    <div class="team-img"><img src="{{ asset('storage/' . $team->image) }}" alt="Team"></div>
                
                    <h4 class="box-title"><a href="">{{ $team->name }}</a></h4><span class="team-desig">{{ $team->role }}</span>
                </div>
            </a>
            </div> -->
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp mb-4" data-wow-delay="00ms"
                        data-wow-duration="1500ms">
                        <div  class="team__item">
                            <div class="image">
                                <img src="{{ asset('storage/' . $team->image) }}" alt="image" class="img-team">
                            </div>
                            <div class="team__content">
                                <h4><a href="{{ route('member.detail', ['id' => $team->id]) }}" class="text-white">{{ $team->name }}</a></h4>
                                <span class="text-white">{{ $team->role }}</span>
                            </div>
                          
</div>
                    </div>

            @endforeach
            @endif
        
        </div>
    </div>

    @stop