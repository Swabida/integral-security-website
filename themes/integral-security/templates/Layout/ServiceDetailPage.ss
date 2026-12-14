<!-- Feature Boxes Start -->
<div class="container-fluid feature py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <h1 class="display-3 mb-4 text-center">$Heading</h1>
        <div class="p-4 pt-1 text-center">
          <h4 class="mb-4">$ShortDescription</h4>
        </div>
        <div class="row g-4 justify-content-center">
            <% if $FeatureBoxes %>
                <% loop $FeatureBoxes %>
                    <!-- Changed from col-xl-3 to col-lg-4 for 3 per row -->
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="row-cols-1 feature-item p-4 h-100">
                            <div class="col-12">
                                <div class="feature-icon mb-4 d-flex align-items-center justify-content-center">
                                    <div class="p-3 d-inline-flex bg-white rounded align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                        <!-- Render the CMS SVG icon, or fallback to a default icon if empty -->
                                        <% if $IconSVG %>
                                            <div class="custom-svg-wrapper" style="width: 50px; height: 60px;">
                                              $IconSVG.RAW
                                            </div>
                                        <% end_if %>
                                    </div>
                                </div>
                                <div class="feature-content d-flex flex-column">
                                    <h5 class="mb-4">$Title</h5>
                                    <p class="mb-0">$Text</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <% end_loop %>
            <% else %>
                <div class="col-12 text-center">
                    <p class="text-muted">No feature boxes yet. Go to the CMS → Add Box.</p>
                </div>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Feature Boxes End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>