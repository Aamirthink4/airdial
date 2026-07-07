@extends('layouts.main')

@section('content')
<div class="bg-secondary pt-5" style="padding-bottom: 10px !important">
  
<!-- Breadcrumb -->
<nav class="container pt-5 pb-4 mb-lg-2" aria-label="breadcrumb">
    <ol class="breadcrumb pt-lg-3 mb-0">
    <li class="breadcrumb-item">
        <a href="index.html"><i class="bx bx-home-alt fs-lg me-1"></i>Home</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Services v.1</li>
    </ol>
</nav>


<!-- Page title + Services grid -->
<section class="container pb-2 pb-md-4 pb-lg-5 mb-3">
    <h1 class="pb-4">Services v.1</h1>
    <div class="row row-cols-1 row-cols-md-2">

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 me-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/cms.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Custom Software Development
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Nisi, dis sed cursus eget pellentesque mattis. Odio eu proin aliquam a. Semper bibendum tellus non tellus, facilisi dignissim in quam massa. Aliquam, feugiat ut cum tellus, sit. Quis consectetur gravida ac ac lectus cursus egestas.</p>
        </div>
        </a>
    </div>

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 ms-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/rocket.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Software Integration
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Id eget blandit sapien cras massa lectus lorem placerat. Quam dolor commodo fermentum bibendum dictumst. Risus pretium eget at viverra eget. Sit neque adipiscing malesuada blandit justo, quam.</p>
        </div>
        </a>
    </div>

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 ms-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/mobile-app.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Mobile App Development
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Nunc, justo, diam orci, dictum purus convallis risus. Suscipit hendrerit at egestas id id blandit interdum est. Integer fames placerat turpis pretium quis hac leo lacus. Orci, dictum nunc mus quis semper eu bibendum enim, morbi.</p>
        </div>
        </a>
    </div>

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 ms-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/analytics.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Business Analytics
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Gravida eget euismod tempus diam dignissim quam. Dignissim magnis blandit faucibus convallis augue nisl, etiam. Feugiat ut molestie non arcu senectus sed. Diam pellentesque sit mattis nec amet varius nunc a sed.</p>
        </div>
        </a>
    </div>

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 ms-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/web-search.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Software Testing
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Quis rhoncus quam venenatis facilisi. Risus dis libero nisl condimentum quis. Tincidunt ultricies vulputate ornare nunc rhoncus in. Ultrices dolor eu natoque volutpat praesent curabitur ultricies.</p>
        </div>
        </a>
    </div>

    <!-- Item -->
    <div class="col py-4 my-2 my-sm-3">
        <a href="services-single-v1.html" class="card card-hover h-100 border-0 shadow-sm text-decoration-none pt-5 px-sm-3 px-md-0 px-lg-3 pb-sm-3 pb-md-0 pb-lg-3 ms-xl-2">
        <div class="card-body pt-3">
            <div class="d-inline-block bg-primary shadow-primary rounded-3 position-absolute top-0 translate-middle-y p-3">
            <img src="assets/img/services/icons/timer.svg" class="d-block m-1" width="40" alt="Icon">
            </div>
            <h2 class="h4 d-inline-flex align-items-center">
            Project Management
            <i class="bx bx-right-arrow-circle text-primary fs-3 ms-2"></i>
            </h2>
            <p class="fs-sm text-body mb-0">Massa dis morbi sagittis, tellus sit gravida. Id ut non ut in faucibus eu, ac. Tempus feugiat enim id pellentesque a sagittis vitae, convallis. Nunc, arcu enim orci ullamcorper aenean. Scelerisque eget a nibh bibendum commodo.</p>
        </div>
        </a>
    </div>
    </div>
</section>

<!-- Industries -->
<section class="container pt-2 pt-lg-0 pb-5 mb-md-4 mb-lg-5">
    <h2 class="h1 text-center pb-3 pb-lg-4">Industries We Serve</h2>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs flex-nowrap justify-content-lg-center overflow-auto pb-2 mb-3 mb-lg-4" role="tablist">
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap active" id="education-tab" data-bs-toggle="tab" data-bs-target="#education" type="button" role="tab" aria-controls="education" aria-selected="true">
            <i class="bx bxs-graduation fs-xl opacity-60 me-2"></i>
            Education
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="ecommerce-tab" data-bs-toggle="tab" data-bs-target="#ecommerce" type="button" role="tab" aria-controls="ecommerce" aria-selected="false">
            <i class="bx bx-cart-alt fs-lg opacity-60 me-2"></i>
            E-Commerce
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="sports-tab" data-bs-toggle="tab" data-bs-target="#sports" type="button" role="tab" aria-controls="sports" aria-selected="false">
            <i class="bx bx-run fs-xl opacity-60 me-2"></i>
            Sports
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="construction-tab" data-bs-toggle="tab" data-bs-target="#construction" type="button" role="tab" aria-controls="construction" aria-selected="false">
            <i class="bx bx-paint-roll fs-lg opacity-60 me-2"></i>
            Construstion
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="medicine-tab" data-bs-toggle="tab" data-bs-target="#medicine" type="button" role="tab" aria-controls="medicine" aria-selected="false">
            <i class="bx bx-plus-medical fs-bse opacity-60 me-2"></i>
            Medicine
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="real-estate-tab" data-bs-toggle="tab" data-bs-target="#real-estate" type="button" role="tab" aria-controls="real-estate" aria-selected="false">
            <i class="bx bx-buildings fs-lg opacity-60 me-2"></i>
            Real Estate
        </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link text-nowrap" id="wellness-tab" data-bs-toggle="tab" data-bs-target="#wellness" type="button" role="tab" aria-controls="wellness" aria-selected="false">
            <i class="bx bx-spa fs-lg opacity-60 me-2"></i>
            Wellness
        </button>
        </li>
    </ul>

    <!-- Tab panes -->
    <div class="tab-content bg-secondary rounded-3 py-4">

        <!-- Education -->
        <div class="tab-pane fade show active" id="education" role="tabpanel" aria-labelledby="education-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Education</h3>
            <p>Vestibulum nunc lectus auctor quis. Natoque lectus tortor lacus, eu. Nunc feugiat nisl maecenas nulla hac morbi. Vitae, donec facilisis sed nunc netus. Venenatis posuere faucibus enim est. Vel dignissim morbi blandit morbi tellus. Arcu ullamcorper quis enim.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/education.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- E-Commerce -->
        <div class="tab-pane fade" id="ecommerce" role="tabpanel" aria-labelledby="ecommerce-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">E-Commerce</h3>
            <p>Curabitur auctor quam ut iaculis suscipit. Morbi ullamcorper tellus eu purus dictum convallis. Duis posuere dui sit amet pellentesque malesuada. Morbi ultrices tortor ut diam molestie, vel pharetra lectus lacinia. Lorem ipsum dolor sit amet.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/ecommerce.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- Sports -->
        <div class="tab-pane fade" id="sports" role="tabpanel" aria-labelledby="sports-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Sports</h3>
            <p>Etiam vehicula commodo nunc, ut tincidunt risus aliquam sit amet. Vivamus ut velit ut odio malesuada tincidunt ut non eros. Curabitur vel quam varius, ullamcorper mi quis, ultrices eros. Nam eget mi ut diam elementum facilisis vehicula eget augue.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/sports.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- Construction -->
        <div class="tab-pane fade" id="construction" role="tabpanel" aria-labelledby="construction-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Construction</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus, nunc in iaculis vestibulum, nunc ex convallis est, ut viverra velit sapien ac erat. Vivamus aliquet mi tellus, vel viverra ex blandit sed. Sed blandit lobortis risus. Aliquam blandit cursus ex sed iaculis.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/construction.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- Medicine -->
        <div class="tab-pane fade" id="medicine" role="tabpanel" aria-labelledby="medicine-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Medicine</h3>
            <p>In vel nulla ac enim pellentesque tristique vel non dui. Integer vulputate ex leo, in accumsan purus consectetur quis. Cras scelerisque orci vel dapibus volutpat. In et consectetur enim. Maecenas lobortis viverra tortor, quis fermentum sem volutpat sit amet.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/medicine.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- Real Estate -->
        <div class="tab-pane fade" id="real-estate" role="tabpanel" aria-labelledby="real-estate-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Real Estate</h3>
            <p>Donec consequat nibh at urna tincidunt tempor. Integer quis lobortis felis. Nulla id quam vestibulum, aliquam mauris vitae, auctor ex. Aliquam augue nulla, faucibus sed lacus ac, placerat elementum nisi. Curabitur enim nunc, dictum et accumsan.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/real-estate.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>

        <!-- Wellness -->
        <div class="tab-pane fade" id="wellness" role="tabpanel" aria-labelledby="wellness-tab">
        <div class="row align-items-center pt-3 pt-sm-4 pt-md-0 px-3 px-sm-4 px-lg-0">
            <div class="col-lg-4 col-md-5 offset-lg-1 text-center text-md-start">
            <h3 class="mb-lg-4">Wellness</h3>
            <p>Morbi ullamcorper tellus eu purus dictum convallis. Duis posuere dui sit amet pellentesque malesuada. Morbi ultrices tortor ut diam molestie, vel pharetra lectus lacinia. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean varius lectus lectus.</p>
            </div>
            <div class="col-lg-6 col-md-7 mt-2 mb-3 mt-md-3">
            <img src="assets/img/services/industries/wellness.jpg" class="d-block rounded-3 my-lg-2 mx-auto me-md-0" width="564" alt="Image">
            </div>
        </div>
        </div>
    </div>
</section>
</div>
@stop