<!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <a href="$BaseHref" class="navbar-brand p-0">
                      <img src="$resourceURL('app/images/logo_transparent.png')" alt="Intergral Security" style="max-height: 80px;">
                    </a>
                    <% if $SiteConfig.HasSocialLinks %>
                        <div class="d-flex align-items-center mt-3">
                            <i class="fas fa-share fa-2x text-white me-2"></i>
                            <% include Socials LinkClass="btn-square btn btn-orange text-white rounded-circle mx-1" %>
                        </div>
                    <% end_if %>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Quick Links</h4>
                    <% loop $Menu(1) %>
                        <a href="$Link"><i class="fas fa-angle-right me-2"></i> $MenuTitle</a>
                    <% end_loop %>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Intergral Security Services</h4>
                    <% if $ServicesHolder %>
                        <a href="$ServicesHolder.Link"><i class="fas fa-angle-right me-2"></i> All Services</a>
                    <% end_if %>
                    <% loop $ServiceDetailPages %>
                        <a href="$Link"><i class="fas fa-angle-right me-2"></i> $MenuTitle</a>
                    <% end_loop %>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="mb-4 text-white">Contact Info</h4>
                    <% if $SiteConfig.Address %>
                        <span class="text-white-50 mb-2"><i class="fa fa-map-marker-alt me-2"></i> $SiteConfig.Address</span>
                    <% end_if %>
                    <% if $SiteConfig.ContactEmail %>
                        <a href="mailto:$SiteConfig.ContactEmail"><i class="fas fa-envelope me-2"></i> $SiteConfig.ContactEmail</a>
                    <% end_if %>
                    <% if $SiteConfig.ContactPhone %>
                        <a href="tel:$SiteConfig.ContactPhoneLink"><i class="fas fa-phone me-2"></i> $SiteConfig.ContactPhone</a>
                    <% end_if %>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright py-4">
    <div class="container align-items-center">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start mb-md-0">
                <span class="text-white"><i class="fas fa-copyright text-light me-2"></i>$Now.Year Intergral Security. All rights reserved.</span>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->