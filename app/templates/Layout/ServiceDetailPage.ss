<% include PageHeader %>

<!-- Feature Boxes Start -->
<section class="feature-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold text-dark mb-3"><% if $Heading %>$Heading<% else %>$Title<% end_if %></h2>
            <% if $ShortDescription %><p class="lead text-muted mx-auto" style="max-width: 700px;">$ShortDescription</p><% end_if %>
        </div>

        <div class="row g-4 justify-content-center">
            <% if $FeatureBoxes %>
                <% loop $FeatureBoxes %>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="feature-card h-100">

                            <div class="feature-card-icon mb-4">
                                <% if $IconSVG %>
                                    <div class="feature-icon-svg">
                                        $IconSVG.RAW
                                    </div>
                                <% else %>
                                    <i class="fas fa-shield-alt"></i>
                                <% end_if %>
                            </div>

                            <h4 class="feature-card-title mb-3">$Title</h4>
                            <p class="feature-card-text mb-0">$Text</p>

                        </div>
                    </div>
                <% end_loop %>
            <% end_if %>
        </div>

    </div>
</section>
<!-- Feature Boxes End -->
