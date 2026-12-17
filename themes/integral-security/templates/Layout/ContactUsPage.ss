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

<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">
        <div class="row g-4 align-items-stretch">

            <!-- LEFT: Dark Contact Information Card -->
            <div class="col-lg-4">
                <div class="contact-info-panel h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="text-white mb-5 fw-normal">Contact information</h3>

                        <!-- Phone -->
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-phone-alt text-white-50 me-3"></i>
                            <span class="text-white">$Phone1</span>
                        </div>

                        <!-- Email -->
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-envelope text-white-50 me-3"></i>
                            <span class="text-white">$Email1</span>
                        </div>

                        <!-- Address -->
                        <div class="d-flex align-items-start mb-5">
                            <i class="fas fa-map-marker-alt text-white-50 me-3 mt-1"></i>
                            <span class="text-white">$AddressText</span>
                        </div>

                        <!-- Business Hours -->
                        <div class="d-flex align-items-center mt-5">
                            <div>
                                <p class="text-white-50 mb-1 small">$BusinessDays</p>
                                <div class="d-flex align-items-center">
                                    <i class="far fa-clock text-white-50 me-3"></i>
                                    <span class="text-white">$BusinessHours</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Icons at bottom -->
                    <div class="d-flex gap-4 mt-5 pt-4">
                        <% if $FacebookURL %><a href="$FacebookURL" class="text-white fs-5"><i class="fab fa-facebook-f"></i></a><% end_if %>
                        <% if $LinkedInURL %><a href="$LinkedInURL" class="text-white fs-5"><i class="fab fa-linkedin-in"></i></a><% end_if %>
                        <% if $InstagramURL %><a href="$InstagramURL" class="text-white fs-5"><i class="fab fa-instagram"></i></a><% end_if %>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-panel h-100 p-4 p-lg-5">
                    $ContactForm
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Contact End -->