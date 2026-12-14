<!-- Carousel Start -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item">
        <video autoplay muted loop playsinline preload="auto"
            class="position-absolute top-0 left-0 w-100 h-100"
            style="object-fit: cover; z-index: -1">
            <source src="/themes/integral-security/images/integral-security1.mp4" type="video/mp4">
       </video> 
       <!-- For IMAGE: uncomment this line and comment the video block -->
       <!-- <div class="position-absolute top-0 start-0 w-100 h-100"
          style="background-image: url('/themes/integral-security/images/hero-bg.jpg');
          background-size: cover;
         background-position: center; z-index: 0;">
       </div> -->

       <div class="carousel-caption">
            <div class="carousel-caption-content p-3">
                <h1 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">$Hero1Title</h1>
                <p class="display-4 text-white mb-4">$Hero1Subtitle</p>
            </div>
        </div>

    </div>
    <div class="header-carousel-item">
        <video autoplay muted loop playsinline preload="auto"
            class="position-absolute top-0 start-0 w-100 h-100"
            style="object-fit: cover; z-index: -1;">
            <source src="/themes/integral-security/images/integral-security2.mp4" type="video/mp4">
        </video>
        <!-- <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background-image: url('/themes/integral-security/images/hero-bg.jpg');
            background-size: cover;
            background-position: center; z-index: 0;">
        </div> -->
        <div class="carousel-caption">
            <div class="carousel-caption-content p-3">
                <h1 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">$Hero2Title</h1>
                <p class="display-4 text-white mb-4">$Hero2Subtitle</p>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->

<!-- Services Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="section-title mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <div class="sub-style">
                <h4 class="sub-title px-3 mb-0">$ServicesSubtitle</h4>
            </div>
            <h1 class="display-3 mb-4">$ServicesHeading</h1>
        </div>

        <div class="row g-4 justify-content-center">
            <% if $HomeServices %>
                <% loop $HomeServices %>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item rounded h-100 d-flex flex-column">
                            <div class="service-icon rounded-top">
                                <% if $IconSVG %>$IconSVG.RAW<% end_if %>
                            </div>
                            <div class="service-content rounded-bottom bg-light p-4 d-flex flex-column flex-grow-1">
                                <div class="service-content-inner">
                                    <h5 class="mb-4">$Title</h5>
                                    <p class="mb-4">$Description</p>
                                    <a href="<% if $Link %>$Link<% else %>/services<% end_if %>" class="btn btn-primary rounded-pill text-black py-2 px-4 mb-2">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <% end_loop %>
            <% else %>
                <div class="col-12 text-center">
                    <p class="text-muted">No services yet. Go to the CMS → Services → <strong>Service Cards</strong> tab → <strong>Add Service</strong>.</p>
                </div>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Services End -->

<!-- About Start -->
<div class="container-fluid about bg-light py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 wow fadeInRight" data-wow-delay="0.4s">

                <div class="section-title text-center mb-5">
                    <div class="sub-style d-inline-block">
                        <h4 class="sub-title px-3 mb-0">$AboutSubtitle</h4>
                    </div>
                </div>

                <h1 class="display-7 mb-4 text-center">$AboutHeading</h1>
                <p class="mb-4">$AboutParagraph1</p>
                <p class="mb-4">$AboutParagraph2</p>
                <p class="mb-4">$AboutParagraph3</p>

                <div class="mt-5">
                    <div class="text-center mb-4">
                        <h2 class="orange">$ValuesHeading</h2>
                    </div>
                    <div class="row g-4 justify-content-center">
                        <% if $HomeValues %>
                            <% loop $HomeValues %>
                                <div class="col-md-4">
                                    <div class="box text-center p-3">
                                        <h3 class="alt-text-color">$Title</h3>
                                        <p>$Text</p>
                                    </div>
                                </div>
                            <% end_loop %>
                        <% end_if %>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Team Start -->
<div class="container-fluid team bg-light py-5">
    <div class="container py-5">
        <div class="section-title mb-5 wow fadeInUp text-center" data-wow-delay="0.2s">
            <div class="sub-style d-inline-block">
                <h4 class="sub-title px-3 mb-0">$TeamSubtitle</h4>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <% if $TeamMembers %>
                <% loop $TeamMembers %>
                    <div class="col-12 col-md-8 col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-card box h-100 text-center p-4 bg-white rounded">
                            <% if $Photo %>
                                <img src="$Photo.Fill(300,300).URL" alt="$Name" class="team-img rounded-circle mb-3">
                            <% end_if %>
                            <h3 class="team-name mb-1">$Name</h3>
                            <p class="team-role mb-3">$Role</p>
                            <p class="team-bio mb-3">$Bio1</p>
                            <p class="team-bio mb-0">$Bio2</p>
                        </div>
                    </div>
                <% end_loop %>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Team End -->


<!-- Testimonial Start -->
<div class="container-fluid testimonial w-100 py-5 wow zoomInDown" data-wow-delay="0.1s">
    <div class="container py-3">
        <div class="section-title mb-4">
            <div class="sub-style">
                <h4 class="sub-title px-3 mb-0">$TestimonialTitle</h4>
            </div>
            <h1 class="display-5 mb-0">$TestimonialSubtitle</h1>
        </div>
        <div class="testimonial-carousel owl-carousel">
            <% if $HomeTestimonials %>
                <% loop $HomeTestimonials %>
                    <div class="testimonial-item">
                        <div class="testimonial-inner">
                            <div class="text-center">
                                <p class="fs-7 mb-1">$Quote</p>
                                <h5 class="mb-1">$ClientName</h5>
                                <h5 class="mb-2">$Role</h5>
                                <p class="mb-2 text-black-50">$Company</p>
                                <div class="d-flex justify-content-center">
                                    <i class="fas fa-star text-secondary"></i>
                                    <i class="fas fa-star text-secondary"></i>
                                    <i class="fas fa-star text-secondary"></i>
                                    <i class="fas fa-star text-secondary"></i>
                                    <i class="fas fa-star text-secondary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <% end_loop %>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Testimonial End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>
