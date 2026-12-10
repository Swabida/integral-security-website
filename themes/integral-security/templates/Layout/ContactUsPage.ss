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
        <div class="section-title mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="sub-style mb-4">
                <h4 class="sub-title text-white px-3 mb-0">$HeaderTitle</h4>
            </div>
        </div>
        <div class="row g-4 align-items-center">
            
            <!-- Contact Form -->
            <div class="col-lg-5 col-xl-5 contact-form wow fadeInLeft" data-wow-delay="0.1s">
                <h2 class="display-5 text-white mb-2">$FormHeading</h2>
                $ContactForm
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-2 col-xl-2 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-transparent rounded">
                    <div class="d-flex flex-column align-items-center text-center mb-4">
                        <div class="bg-white d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-map-marker-alt fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-dark">$AddressLabel</h4>
                        <p class="mb-0 text-white">$AddressText</p>
                    </div>
                    <div class="d-flex flex-column align-items-center text-center mb-4">
                        <div class="bg-white d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-phone-alt fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-dark">$PhoneLabel</h4>
                        <% if $Phone1 %><p class="mb-0 text-white">$Phone1</p><% end_if %>
                        <% if $Phone2 %><p class="mb-0 text-white">$Phone2</p><% end_if %>
                    </div>
                    <div class="d-flex flex-column align-items-center text-center">
                        <div class="bg-white d-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; border-radius: 50px;">
                            <i class="fa fa-envelope-open fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-dark">$EmailLabel</h4>
                        <% if $Email1 %><p class="mb-0 text-white">$Email1</p><% end_if %>
                        <% if $Email2 %><p class="mb-0 text-white">$Email2</p><% end_if %>
                    </div>
                </div>
            </div>
            
            <!-- Socials & Map -->
            <div class="col-lg-5 col-xl-5 wow fadeInRight" data-wow-delay="0.3s">
                <div class="d-flex justify-content-center mb-4">
                    <% if $FacebookURL %><a class="btn btn-lg-square btn-light rounded-circle mx-2" href="$FacebookURL"><i class="fab fa-facebook-f"></i></a><% end_if %>
                    <% if $TwitterURL %><a class="btn btn-lg-square btn-light rounded-circle mx-2" href="$TwitterURL"><i class="fab fa-twitter"></i></a><% end_if %>
                    <% if $InstagramURL %><a class="btn btn-lg-square btn-light rounded-circle mx-2" href="$InstagramURL"><i class="fab fa-instagram"></i></a><% end_if %>
                    <% if $LinkedInURL %><a class="btn btn-lg-square btn-light rounded-circle mx-2" href="$LinkedInURL"><i class="fab fa-linkedin-in"></i></a><% end_if %>
                </div>
                <div class="rounded h-100">
                    <% if $MapEmbedURL %>
                        <iframe class="rounded w-100" 
                        style="height: 500px; border:0;" src="$MapEmbedURL" 
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <% end_if %>
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>