<% if $SiteTestimonials %>
<!-- Testimonial Start -->
<div class="container-fluid testimonial py-5">
    <div class="container py-4">
        <div class="testimonial-carousel owl-carousel">
            <% loop $SiteTestimonials %>
                <div class="testimonial-item">
                    <div class="testimonial-card">

                        <div class="testimonial-header">
                            <% if $RatingStars %>
                                <div class="testimonial-stars" role="img" aria-label="Rated $StarCount out of 5">
                                    <% loop $RatingStars %><i class="<% if $Filled %>fas<% else %>far<% end_if %> fa-star" aria-hidden="true"></i><% end_loop %>
                                </div>
                            <% end_if %>
                            <% if $Photo %>
                                <img src="$Photo.Fill(80,80).URL" alt="$ClientName" class="testimonial-avatar">
                            <% else %>
                                <div class="testimonial-avatar-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            <% end_if %>
                        </div>

                        <p class="testimonial-quote">$Quote</p>

                        <% if $Company %>
                            <div class="testimonial-company">$Company</div>
                        <% end_if %>

                        <hr class="testimonial-divider">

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
