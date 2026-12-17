<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">$HeaderTitle</h3>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="/">$HeaderHome</a></li>
            <li class="breadcrumb-item active text-primary">$HeaderTitle</li>
        </ol>
    </div>
</div>
<!-- Header End -->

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
            <% if $Services %>
                <% loop $Services %>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item rounded h-100 d-flex flex-column">
                            <div class="service-icon rounded-top">
                                <% if $IconSVG %>$IconSVG.RAW<% end_if %>
                            </div>
                            <div class="service-content rounded-bottom bg-light p-4 d-flex flex-column flex-grow-1">
                                <div class="service-content-inner">
                                    <h5 class="mb-4">$Title</h5>
                                    <p class="mb-4">$Description</p>
                                    <a href="<% if $Link %>$Link<% else %>/services<% end_if %>" class="btn btn-primary rounded-pill text-blacks py-2 px-4 mb-2">Read More</a>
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
<!-- Testimonial Start -->
<div class="container-fluid testimonial py-5 wow zoomInDown" data-wow-delay="0.1s">
    <div class="container py-4">
        <div class="section-title text-center mb-4">
            <div class="sub-style d-inline-block">
                <h4 class="sub-title px-3 mb-0">$TestimonialTitle</h4>
            </div>
            <h1 class="display-5 mb-0">$TestimonialSubtitle</h1>
        </div>

        <div class="testimonial-carousel owl-carousel">
            <% if $HomeTestimonials %>
                <% loop $HomeTestimonials %>
                    <div class="testimonial-item">
                        <div class="testimonial-card">
                            
                            <!-- Top row: Stars (left) + Avatar (right) -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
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
                            <p class="testimonial-quote">"$Quote"</p>
                            <% if $Company %>
                                <div class="testimonial-company">$Company</div>
                            <% end_if %>
                            <hr class="testimonial-divider">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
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
