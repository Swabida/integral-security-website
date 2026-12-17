<!-- Carousel Start -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item">
        <% if $HeroImage1 %>
            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background-image: url('$HeroImage1.URL');
                        background-size: cover;
                        background-position: center;
                        z-index: 0;">
            </div>
        <% end_if %>

         <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-text-wrap">
                            <p class="hero-eyebrow">$Hero1Subtitle</p>
                            <div class="hero-accent-line"></div>
                            <h1 class="hero-title">$Hero1Title</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-carousel-item">
        <% if $HeroImage2 %>
            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background-image: url('$HeroImage2.URL');
                        background-size: cover;
                        background-position: center;
                        z-index: 0;">
            </div>
        <% end_if %>

                <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-text-wrap">
                            <p class="hero-eyebrow">$Hero2Subtitle</p>
                            <div class="hero-accent-line"></div>
                            <h1 class="hero-title">$Hero2Title</h1>
                        </div>
                    </div>
                </div>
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
            <h1 class="display-4 mb-4">$ServicesHeading</h1>
        </div>

        <div class="row g-4 justify-content-center">
            <% if $HomeServices %>
                <% loop $HomeServices %>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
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

                <!-- Our Values -->
                <div class="mt-5">
                    <div class="text-center mb-5">
                        <h2 class="orange fw-normal" style="font-family: 'Playfair Display', serif;">$ValuesHeading</h2>
                    </div>

                    <div class="row g-4 justify-content-center">
                        <% if $HomeValues %>
                            <% loop $HomeValues %>
                                <div class="col-md-6 col-lg-4 ">
                                    <div class="value-card h-100 w-100">
                                        <div class="d-flex justify-content-between align-items-start mb-4">
                                            <div class="value-icon">
                                                <% if $IconSVG %>
                                                    $IconSVG.RAW
                                                <% else %>
                                                    <i class="fas fa-hourglass-half"></i>
                                                <% end_if %>
                                            </div>
                                            <span class="value-number">$Pos</span>
                                        </div>
                                        <h4 class="value-title mb-3">$Title</h4>
                                        <p class="value-text mb-0">$Text</p>
                                    </div>
                                </div>
                            <% end_loop %>
                        <% else %>
                            <div class="col-12 text-center text-muted">
                                <p>No values yet. Add them in the CMS → About Us → Values tab.</p>
                            </div>
                        <% end_if %>
                    </div>
                </div>
                <!-- End Our Values -->

            </div>
        </div>
    </div>
</div>
<!-- About End -->
<!-- Team Start -->
<div class="container-fluid team py-5" style="background: #d9d5d0;">
    <div class="container py-5">
        <div class="section-title text-center mb-5">
            <div class="sub-style d-inline-block">
                <h5 class="sub-title mb-2">OUR TEAM</h5>
            </div>
            <h1 class="display-5 fw-normal" style="font-family: 'Playfair Display', serif;">
                Meet the minds behind the company
            </h1>
        </div>

        <div class="row g-5 justify-content-center text-center">
            <% if $TeamMembers %>
                <% loop $TeamMembers %>
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                        <div class="team-profile">

                            <!-- Circular Portrait -->
                            <div class="team-photo-wrap mb-4">
                                <% if $Photo %>
                                    <img src="$Photo.Fill(260,260).URL" alt="$Name" class="team-photo">
                                <% else %>
                                    <div class="team-photo-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <% end_if %>
                            </div>
                            <p class="team-role-text mb-1">$Role</p>
                            <h4 class="team-name-text mb-3">$Name</h4>
                            <% if $BioLink %>
                                <a href="$BioLink" class="btn btn-outline-dark rounded-pill px-4 py-2 team-read-btn">
                                    Read About <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            <% else_if $Bio1 %>
                                <button type="button" class="btn btn-outline-dark rounded-pill px-4 py-2 team-read-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#teamModal{$ID}">
                                    Read About <i class="fas fa-arrow-right ms-1"></i>
                                </button>

                                <!-- Modal with full bio -->
                                <div class="modal fade" id="teamModal{$ID}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content rounded-4 border-0 shadow">
                                            <div class="modal-header border-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center px-4 pb-5">
                                                <img src="$Photo.Fill(140,140).URL" alt="$Name" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;">
                                                <p class="text-uppercase text-muted small mb-1" style="letter-spacing:2px;">$Role</p>
                                                <h3 class="mb-4" style="font-family:'Playfair Display',serif;">$Name</h3>
                                                <p class="text-start text-muted">$Bio1</p>
                                                <% if $Bio2 %>
                                                    <p class="text-start text-muted">$Bio2</p>
                                                <% end_if %>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <% end_if %>

                        </div>
                    </div>
                <% end_loop %>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Testimonial Start -->
<div class="container-fluid testimonial py-5">
    <div class="container py-4">
        <div class="testimonial-carousel owl-carousel">
            <% if $HomeTestimonials %>
                <% loop $HomeTestimonials %>
                    <div class="testimonial-item">
                        <div class="testimonial-card">

                            <!-- Top row: Stars + Avatar -->
                            <div class="testimonial-header">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <% if $Photo %>
                                    <img src="$Photo.Fill(80,80).URL" alt="$ClientName" class="testimonial-avatar">
                                <% else %>
                                    <div class="testimonial-avatar-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <% end_if %>
                            </div>

                            <!-- Quote -->
                            <p class="testimonial-quote">$Quote</p>

                            <!-- Company -->
                            <% if $Company %>
                                <div class="testimonial-company">$Company</div>
                            <% end_if %>

                            <!-- Divider -->
                            <hr class="testimonial-divider">

                            <!-- Name + Role -->
                            <div class="testimonial-footer">
                                <div>
                                    <h5 class="testimonial-name mb-0">$ClientName</h5>
                                    <p class="testimonial-role mb-0">$Role</p>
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
