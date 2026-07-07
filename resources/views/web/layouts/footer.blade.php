<!-- Footer area start here -->
<footer class="footer-area secondary-bg">

    <div class="footer__shadow-shape">
        <img src="assets-new/images/shape/footer-shadow-shape.png" alt="shodow">
    </div>
    <div class="container">
        <div class="footer__wrp pt-80 pb-30">
            <div class="footer__item item-big wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                <a href="{{ url('/') }}" class="logo mb-30 d-flex align-items-center gap-2">
                  <img src="{{ asset('assets-new/images/logo/logo.png') }}" alt="image">

                    <!-- <h3 class="text-white fw8">AirDial</h3> -->
                </a>
                <p>AirDial address the ever evolving changes and needs of modern business and provide solutions through
                    innovative software and customised mobile applications</p>
                <div class="social-icon">
                     <a href="https://www.facebook.com/profile.php?id=61576707247086" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                     <a href="https://www.instagram.com/airdialbposolutions/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                     <a href="https://x.com/AirdialS55733" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                     <a href="https://www.linkedin.com/company/airdial-bpo-solutions" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                     <a href="https://www.youtube.com/@AirdialBPOSolutions" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                 </div>
            </div>
            <!--   <div class="footer__item item-sm wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <h3 class="footer-title">IT Solution</h3>
                 <ul>
                     @php
                     $servicesSubMenus = App\Models\Page::select('title', 'id', 'slug')
                     ->where('menu_id', 2)
                     ->whereRaw('LENGTH(title) < 25') // Condition for title length
                         ->limit(4)
                         ->get();
                         @endphp
                         @foreach($servicesSubMenus as $servicesSubMenu)
                         <li><a href="{{ $servicesSubMenu->slug }}"><i class="fa-regular fa-angles-right me-1"></i> {{ $servicesSubMenu->title }}</a></li>
                         @endforeach
                 </ul>
                
             </div> -->
            <div class="footer__item item-sm wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <h3 class="footer-title">Quick Link</h3>
                <ul>
                    <li><a href="aboutus"><i class="fa-regular fa-angles-right me-1"></i> About </a></li>
                    <li><a href="services"><i class="fa-regular fa-angles-right me-1"></i> Our Services</a>
                    </li>
                     <li><a href="{{ url('blogs') }}"><i class="fa-regular fa-angles-right me-1"></i>Blog</a></li>
                    <li><a href="privacy-policy"><i class="fa-regular fa-angles-right me-1"></i> Privacy Policy</a></li>
                    <li><a href="terms-condition"><i class="fa-regular fa-angles-right me-1"></i> Terms & Condition</a>
                    </li>
                    <li><a href="how-its-works"><i class="fa-regular fa-angles-right me-1"></i> How it's Works</a>
                    </li>
                    <!-- <li><a href="team.html"><i class="fa-regular fa-angles-right me-1"></i> Our Team</a></li> -->
                </ul>
            </div>
            <div class="footer__item item-big wow fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <h3 class="footer-title">Contact Us</h3>
                <p class="mb-20">Airdial BPO Solutions, GF-3, A-202, Block- A, Sector 63, Noida, UP, Pin- 201301</p>
                <ul class="footer-contact">
                    <li>
                        <i class="fa-regular fa-clock"></i>
                        <div class="info">
                            <h5>
                                Working Hours:
                            </h5>
                            <p>Mon - Sat: 10.00 AM - 7.00 PM</p>
                        </div>
                    </li>
                    <li>
                        <i class="fa-duotone fa-phone"></i>
                        <div class="info">
                            <h5>
                                Phone Call:
                            </h5>
                            <p>9355884424</p>
                        </div>
                    </li>
                    <li>
                        <i class="fa-duotone fa-envelope"></i>
                        <div class="info">
                            <h5>
                                Email id:
                            </h5>
                            <p>hr@airdial.in / info@airdial.in</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer__copyright">
        <div class="container">
            <div class="d-flex gap-1 flex-wrap align-items-center justify-content-md-between justify-content-center">
                <p class="wow fadeInDown" data-wow-delay="00ms" data-wow-duration="1500ms">&copy; All Copyright
                    {{date('Y')}}
                    by <a href="#0">AirDial BPO Solutions</a>
                </p>
                <ul class="d-flex align-items-center gap-4 wow fadeInDown" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <li><a href="terms-condition">Terms & Condition</a></li>
                    <li><a href="privacy-policy">Privacy Policy</a></li>
                    <li><a href="how-its-works">How it's Works</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!-- Footer area end here -->

<!-- Back to top area start here -->
<div class="scroll-up">
    <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
<!-- Back to top area end here -->

<!-- Jquery 3.7.0 Min Js -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- <script src="assets-new/js/jquery-3.7.1.min.js"></script> -->
<!-- Bootstrap min Js -->
<script src="assets-new/js/bootstrap.min.js"></script>
<!-- Mean menu Js -->
<script src="assets-new/js/meanmenu.js"></script>
<!-- Swiper bundle min Js -->
<script src="assets-new/js/swiper-bundle.min.js"></script>
<script src="assets-new/js/custom-swiper.js"></script>
<!-- Counterup min Js -->
<script src="assets-new/js/jquery.counterup.min.js"></script>
<!-- Wow min Js -->
<script src="assets-new/js/wow.min.js"></script>
<!-- Pace min Js -->
<script src="assets-new/js/pace.min.js"></script>
<!-- Magnific popup min Js -->
<script src="assets-new/js/magnific-popup.min.js"></script>
<!-- Nice select min Js -->
<script src="assets-new/js/nice-select.min.js"></script>
<!-- Isotope pkgd min Js -->
<script src="assets-new/js/isotope.pkgd.min.js"></script>
<!-- Waypoints Js -->
<script src="assets-new/js/jquery.waypoints.js"></script>
<!-- Script Js -->
<script src="assets-new/js/script.js"></script>



<script>
    // document.addEventListener("DOMContentLoaded", function () {
    //     if (window.location.hash === "#ourMission" && window.location.pathname.includes("aboutus")) {
    //         setTimeout(function () {
    //             const target = document.getElementById("ourMission");
    //             if (target) {
    //                 const offset = 150;
    //                 const elementPosition = target.getBoundingClientRect().top + window.scrollY;
    //                 window.scrollTo({
    //                     top: elementPosition - offset,
    //                     behavior: "smooth"
    //                 });
    //             }
    //         }, 300); 
    //     }
    // });


    document.addEventListener("DOMContentLoaded", function () {
        const validHashes = ["#ourMission", "#ourVision"];
        const currentHash = window.location.hash;

        if (validHashes.includes(currentHash) && window.location.pathname.includes("aboutus")) {
            setTimeout(function () {
                const target = document.getElementById(currentHash.substring(1)); // Remove '#' to get the ID
                if (target) {
                    const offset = 150;
                    const elementPosition = target.getBoundingClientRect().top + window.scrollY;
                    window.scrollTo({
                        top: elementPosition - offset,
                        behavior: "smooth"
                    });
                }
            }, 300);
        }
    });

    $('.close-form').click(function () {
        $('.enquiry-form-modal').fadeOut();
    });

    $('#enquiryForm').submit(function (e) {
        e.preventDefault();

        var formData = $(this).serialize();
        var baseUrl = $(this).attr('action');

        $.ajax({
            url: baseUrl,
            type: 'POST',
            dataType: 'JSON',
            data: formData,
            beforeSend: function () {
                $('.removeErr').html('');
                $("#enquiryFormBtn").html('Please Wait...');
                $("#enquiryFormMessage").removeClass('alert alert-danger alert-success').hide();
            },
            success: function (res) {
                if (res.error == true) {
                    if (res.eType == 'field') {
                        $.each(res.errors, function (index, val) {
                            $(`#enquiryForm${capitalizeFirstLetter(index)}Error`).html(val);
                        });
                    } else {
                        $("#enquiryFormMessage").show().addClass('alert alert-danger').html(res.msg)
                    }
                } else {
                    $("#enquiryFormMessage").show().addClass('alert alert-success').html(res.msg)

                    var timeoutSucc = setTimeout(function () {
                        $('#enquiryForm')[0].reset();
                        $('.enquiry-form-modal').fadeOut();
                        clearTimeout(timeoutSucc);
                    }, 4000);
                }

                $("#enquiryFormBtn").html('Submit');

                var timeout = setTimeout(function () {
                    $("#enquiryFormMessage").removeClass('alert alert-danger alert-success').hide();
                    clearTimeout(timeout);
                }, 4000);
            }
        })
    });

    // ===============================
    // Disable body scroll when popup open
    // ===============================
    setInterval(function () {
        if ($('.enquiry-form-modal').is(':visible')) {
            $('body').addClass('no-scroll');
        } else {
            $('body').removeClass('no-scroll');
        }
    }, 100);

    // Helper function to capitalize field names
    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }


</script>
</body>


</html>