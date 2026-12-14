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
                <h1 class="display-7 mb-4 text-center">$AboutHeading</h1>
                <p class="mb-4">$AboutParagraph1</p>
                <p class="mb-4">$AboutParagraph2</p>
                <p class="mb-4">$AboutParagraph3</p>

                <div class="mt-5">
                    <div class="text-center mb-4">
                        <h1 class="orange">$ValuesHeading</h1>
                    </div>
                    <div class="row g-4 justify-content-center">
                        <% if $HomeValues %>
                            <% loop $HomeValues %>
                                <div class="col-md-4">
                                    <div class="box text-center p-3">
                                        <h3 class="alt-text-color">$Title</h3>
                                        <p>$Text</p>
                                    </div>
                                </div>
                            <% end_loop %>
                        <% end_if %>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->


<!-- Team Start -->
<div class="container-fluid team bg-light py-5">
    <div class="container py-5">
        <div class="section-title mb-5 wow fadeInUp text-center" data-wow-delay="0.2s">
            <div class="sub-style d-inline-block">
                <h4 class="sub-title px-3 mb-0">$TeamSubtitle</h4>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <% if $TeamMembers %>
                <% loop $TeamMembers %>
                    <div class="col-12 col-md-8 col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-card box h-80 text-center p-4 bg-white rounded">
                            <% if $Photo %>
                                <img src="$Photo.Fill(300,300).URL" alt="$Name" class="team-img rounded-circle mb-3">
                            <% end_if %>
                            <h3 class="team-name mb-1">$Name</h3>
                            <p class="team-role mb-3">$Role</p>
                            <p class="team-bio mb-3">$Bio1</p>
                            <p class="team-bio mb-0">$Bio2</p>
                        </div>
                    </div>
                <% end_loop %>
            <% end_if %>
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>