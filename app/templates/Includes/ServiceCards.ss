<% if $ServiceList %>
<!-- Services Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="section-title mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <div class="sub-style">
                <h4 class="sub-title px-3 mb-0">$ServicesSubtitle</h4>
            </div>
            <h2 class="$HeadingClass mb-4">$ServicesHeading</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <% loop $ServiceList %>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item rounded h-100 d-flex flex-column">
                        <div class="service-icon rounded-top">
                            <% if $IconSVG %>$IconSVG.RAW<% end_if %>
                        </div>
                        <div class="service-content rounded-bottom bg-light p-4 d-flex flex-column flex-grow-1">
                            <div class="service-content-inner">
                                <h5 class="mb-4">$Title</h5>
                                <p class="mb-4">$Description</p>
                                <% if $ReadMoreLink %>
                                    <a href="$ReadMoreLink" class="btn btn-primary rounded-pill text-black py-2 px-4 mb-2">Read More</a>
                                <% end_if %>
                            </div>
                        </div>
                    </div>
                </div>
            <% end_loop %>
        </div>
    </div>
</div>
<!-- Services End -->
<% end_if %>
