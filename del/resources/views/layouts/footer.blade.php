
</main>
<div class="cursor-dot-outline"></div>
    <div class="cursor-dot"></div>
    <!-- Footer -->
    <footer class="footer d-none position-relative bg-grey pt-5 pb-4 pb-lg-5">
      <span class="position-absolute top-0 start-0 d-dark-mode-block d-none w-100 h-100 bg-secondary opacity-75"></span>
      <div class="position-relative container pt-lg-4" data-bs-theme="dark">
        <div class="row pb-5">
          <div class="col-lg-4 col-md-6">
            <div class="navbar-brand text-black p-0 me-0 mb-3 mb-lg-4">
              <img src="/storage/{{$settings['logo']}}" width="67" alt="Softwarelab">
              Softwarelab
            </div>
            <p class="fs-sm text-black opacity-70 pb-lg-3 mb-4"></p>
            <form class="needs-validation" novalidate>
              <label for="subscr-email" class="form-label">Subscribe to our newsletter</label>
              <div class="input-group">
                <input type="email" id="subscr-email" class="form-control rounded-start ps-5" placeholder="Your email" required>
                <i class="bx bx-envelope fs-lg text-black position-absolute top-50 start-0 translate-middle-y ms-3 zindex-5"></i>
                <div class="invalid-tooltip position-absolute top-100 start-0">Please provide a valid email address.</div>
                <button type="submit" class="btn btn-primary">Subscribe</button>
              </div>
            </form>
          </div>
          <div class="col-xl-6 col-lg-7 col-md-5 offset-xl-2 offset-md-1 pt-4 pt-md-1 pt-lg-0">
            <div id="footer-links" class="row">
              <div class="col-lg-4">
                <h6 class="mb-2">
                  <a href="#useful-links" class="d-block text-dark dropdown-toggle d-lg-none py-2" data-bs-toggle="collapse">Useful Links</a>
                </h6>
                <div id="useful-links" class="collapse d-lg-block" data-bs-parent="#footer-links">
                  <ul class="nav flex-column pb-lg-1 mb-lg-3">
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Home</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Services</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Our Clients</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Testimonials</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">News</a></li>
                  </ul>
                  <ul class="nav flex-column mb-2 mb-lg-0">
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Terms &amp; Conditions</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Privacy Policy</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-4 col-lg-3">
                <h6 class="mb-2">
                  <a href="#social-links" class="d-block text-dark dropdown-toggle d-lg-none py-2" data-bs-toggle="collapse">Socials</a>
                </h6>
                <div id="social-links" class="collapse d-lg-block" data-bs-parent="#footer-links">
                  <ul class="nav flex-column mb-2 mb-lg-0">
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Facebook</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">LinkedIn</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Twitter</a></li>
                    <li class="nav-item"><a href="#" class="nav-link d-inline-block px-0 pt-1 pb-2">Instagram</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-4 col-lg-5 pt-2 pt-lg-0">
                <h6 class="mb-2">Contact Us</h6>
                <a href="mailto:info@softwarelab.co.in" class="fw-medium">info@softwarelab.co.in</a>
              </div>
            </div>
          </div>
        </div>
        <p class="nav d-block fs-xs text-center text-md-start pb-2 pb-lg-0 mb-0">
          <span class="text-light opacity-50">&copy; All rights reserved.</span>
          
        </p>
      </div>
    </footer>

<footer>
  <style>
    

  h1.display-2.mb-0 {
    font-size: 72px;
    background: -webkit-linear-gradient(#6366f1, #999ad5);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.curow {
    display: flex;
    justify-content: space-between;
}
.imp-link ul {
    display: flex;
    column-gap: 28px;
    list-style: none;
    margin-bottom: 0px;
}
.copyright {
    background: #161313;
    padding: 10px 0px;
    color: #fff;
    font-size: 13px;
}
.copyright ul li a{ text-decoration: none; color: #fff;}

.main-footer {
    padding: 50px 0px;
    background: #201e1e;
    color: #fff;
}
.f-link ul li a {
    text-decoration: none;
    color: #fff;
}
.f-link ul {
    margin: 0px;
    padding: 0px;
    list-style: none;
}
.f-link h3 {
    text-transform: capitalize;
    font-size: 21px;
    position: relative;
    color: #fff;
}
.f-link h3::before{ content: ""; position: absolute;}
.f-link h3::before {
    content: "";
    position: absolute;
    width: 40%;
    height: 2px;
    display: block;
    top: 31px;
    background: #794ccd;
}
.f-link h3::after {
    content: "";
    position: absolute;
    width: 12%;
    height: 2px;
    display: block;
    top: 31px;
    background: #6366f1;
}
.mid {
    margin: 0px 53px;
}
.f-link ul li {
    padding: 5px 0px;
}



@media only screen and (max-width: 767px) {
  .mid {
    margin: 0px 0px;
}
.f-link {
    margin-bottom: 37px;
}
.curow {
    display: flex;
    justify-content: space-between;
    flex-direction: column-reverse;
    text-align: center;
}
.imp-link ul {
    display: flex;
    column-gap: 16px;
    list-style: none;
    margin-bottom: 14px;
}
.main-footer{ padding-bottom: 0px;}


}




</style>
  <div class="main-footer">
    <div class="container">
      <div class="row">
        
        <div class="col-12 col-lg-4">
          <div class="footer-info-companey">
<!-- <img src="/storage/{{$settings['logo']}}" class="img-fluid" width="50"> -->
<p>SoftwareLab address the ever evolving changes and needs of modern business and provide solutions through innovative software and customised mobile applications</p>


          </div>
          
        </div>
        <div class="col-12 col-lg-5">
          <div class="mid">
          <div class="row">
            <div class="col-12 col-lg-6">
              <div class="f-link">
                <h3>company</h3>
                <ul>
                  <li><a href="/">Home</a></li>
                  <li><a href="/about">About</a></li>
                  <li><a href="/blogs">Blog</a></li>
                  
                
                </ul>
            </div>
            </div>
            <div class="col-12 col-lg-6">
              <div class="f-link">
                <h3>Services</h3>
                <ul>
                  <li><a href="/mobile-app-development">App Development</a></li>
                  <li><a href="/ui-ux-development">UI/UX Development</a></li>
                  <li><a href="/saas">SaaS Development</a></li>
                  <li><a href="/web-development">Website development</a></li>
              
                </ul>
            </div>
          </div>
        </div>

        
       
      </div>
    </div>
    <div class="col-12 col-lg-3">
      <div class="f-link">
        <h3>Contact</h3>
        <ul>
          <li><a href="tel:+91 9355933275">+91 9355933275</a></li>
          <li><a href="mailto:info@softwarelab.co.in">info@softwarelab.co.in</a></li>
          <li>207, T4, Assotech Business Cresterra, Sector 135, Noida</li>
        </ul>
      </div>
           
  </div>
  </div>
  </div>
  </div>



  <div class="copyright">
    <div class="container">
    <div class="curow">
      <div class=""><p class="m-0">Copyright ©2024 Softwarelab Pvt Ltd, India. All Rights Reserved.</p></div>
      <div class="imp-link">
        <ul>
          <li><a href="#">Privacy Policy   </a></li>
          <li>|</li>
          <li><a href="#">Terms and Conditions  </a></li>
        </ul>
      </div>
    </div>
    </div>
  </div>
</footer>

    <!-- Back to top button -->
    <a href="#top" class="btn-scroll-top" data-scroll>
      <span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span>
      <i class="btn-scroll-top-icon bx bx-chevron-up"></i>
    </a>


    <!-- Vendor Scripts -->
    <script src="/assets/vendor/rellax/rellax.min.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main Theme Script -->
    <script src="/assets/js/theme.min.js"></script>
    <script src="/assets/js/custom.js"></script>

	<!-- Bootstrap carousel Script -->
    <!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>-->

    @yield('scripts')
  </body>
</html>
