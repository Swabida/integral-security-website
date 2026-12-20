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
                            <h2 class="hero-title">$Hero2Title</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Carousel End -->


<% include ServiceCards ServiceList=$SiteServices.Limit(6), HeadingClass="display-4" %>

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
                <h2 class="display-7 mb-4 text-center">$AboutHeading</h2>
                <p class="mb-4">$AboutParagraph1</p>
                <p class="mb-4">$AboutParagraph2</p>
                <p class="mb-4">$AboutParagraph3</p>

                <% include Values %>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<% include Team Label="OUR TEAM", Background="#d9d5d0" %>

<% include Testimonials %>
