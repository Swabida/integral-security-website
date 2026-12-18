<% include PageHeader %>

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

                    <% if $SiteConfig.ContactEmail %>
                        <div class="contact-detail d-flex align-items-center mb-3">
                            <span class="contact-icon"><i class="fas fa-envelope"></i></span>
                            <a class="contact-text" href="mailto:$SiteConfig.ContactEmail">$SiteConfig.ContactEmail</a>
                        </div>
                    <% end_if %>

                    <% if $SiteConfig.Address %>
                        <div class="contact-detail d-flex align-items-center mb-3">
                            <span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <span class="contact-text">$SiteConfig.Address</span>
                        </div>
                    <% end_if %>

                    <% if $SiteConfig.ContactPhone %>
                        <div class="contact-detail d-flex align-items-center mb-3">
                            <span class="contact-icon"><i class="fas fa-phone-alt"></i></span>
                            <a class="contact-text" href="tel:$SiteConfig.ContactPhoneLink">$SiteConfig.ContactPhone</a>
                        </div>
                    <% end_if %>

                    <% if $SiteConfig.BusinessHours %>
                        <div class="contact-detail d-flex align-items-center">
                            <span class="contact-icon"><i class="fas fa-clock"></i></span>
                            <span class="contact-text">$SiteConfig.BusinessHours</span>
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
