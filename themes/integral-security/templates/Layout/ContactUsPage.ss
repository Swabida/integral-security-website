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

        <div class="row g-4 justify-content-center align-items-stretch">

            <!-- LEFT COLUMN -->
            <div class="col-lg-6 d-flex flex-column">
                <p class="contact-top-label text-center mb-3">$InfoLabel</p>

                <div class="contact-glass-card flex-grow-1">
                    <h2 class="contact-info-heading mb-3">$InfoHeading</h2>

                    <% if $InfoDescription %>
                        <p class="contact-info-desc mb-4">$InfoDescription</p>
                    <% end_if %>

                    <div class="contact-detail d-flex align-items-center mb-3">
                        <span class="contact-icon"><i class="fas fa-envelope"></i></span>
                        <span class="contact-text">$EmailLabel</span>
                    </div>

                    <div class="contact-detail d-flex align-items-center mb-3">
                        <span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <span class="contact-text">$AddressLabel</span>
                    </div>

                    <div class="contact-detail d-flex align-items-center mb-3">
                        <span class="contact-icon"><i class="fas fa-phone-alt"></i></span>
                        <span class="contact-text">$PhoneLabel</span>
                    </div>

                    <% if $BusinessHours %>
                        <div class="contact-detail d-flex align-items-center">
                            <span class="contact-icon"><i class="fas fa-clock"></i></span>
                            <span class="contact-text">$BusinessHours</span>
                        </div>
                    <% end_if %>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="col-lg-6 d-flex flex-column">
                <p class="contact-top-label text-center mb-3">$FormLabel</p>

                <div class="contact-glass-card flex-grow-1">
                    $ContactForm
                </div>
            </div>

        </div>

        <!-- MAP -->
        <% if $MapEmbedURL %>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="contact-map-wrap">
                        <iframe src="$MapEmbedURL"
                                width="100%"
                                height="450"
                                style="border:0; border-radius:16px; display:block;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        <% end_if %>

    </div>
</div>
<!-- Contact End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>   