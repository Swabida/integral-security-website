<% if $SiteTestimonials %>
<!-- Testimonial Start -->
<div class="container-fluid testimonial py-5">
    <div class="container py-4">

        <!-- Section heading (CMS driven with fallback) -->
        <div class="section-title text-center mb-5">
            <span class="sub-title">
                <% if $TestimonialTitle %>$TestimonialTitle<% else %>Testimonials<% end_if %>
            </span>
            <h1 class="display-6 fw-normal mt-2">
                <% if $TestimonialSubTitle %>$TestimonialSubTitle<% else %>What Our Clients Say<% end_if %>
            </h1>
        </div>

        <div class="testimonial-carousel owl-carousel">
            <% loop $SiteTestimonials %>
                <div class="testimonial-item">
                    <div class="testimonial-card">

                        <!-- Stars from CMS rating -->
                        <% if $RatingStars %>
                            <div class="testimonial-header">
                                <div class="testimonial-stars" role="img" aria-label="Rated $StarCount out of 5">
                                    <% loop $RatingStars %>
                                        <i class="<% if $Filled %>fas<% else %>far<% end_if %> fa-star" aria-hidden="true"></i>
                                    <% end_loop %>
                                </div>
                            </div>
                        <% end_if %>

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
        </div>
    </div>
</div>
<!-- Testimonial End -->
<% end_if %>