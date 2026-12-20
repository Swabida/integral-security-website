<!-- Spinner Start -->
<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>
<!-- Spinner End -->

<!-- Topbar Start -->
<div class="container-fluid bg-dark px-5 d-none d-lg-block">
    <div class="row gx-0 align-items-center" style="height: 45px;">
        <div class="col-lg-8 text-center text-lg-start mb-lg-0">
            <div class="d-flex flex-wrap">
                <% if $SiteConfig.Address %>
                    <span class="text-light me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>$SiteConfig.Address</span>
                <% end_if %>
                <% if $SiteConfig.ContactPhone %>
                    <a href="tel:$SiteConfig.ContactPhoneLink" class="text-light me-4"><i class="fas fa-phone-alt text-primary me-2"></i>$SiteConfig.ContactPhone</a>
                <% end_if %>
                <% if $SiteConfig.ContactEmail %>
                    <a href="mailto:$SiteConfig.ContactEmail" class="text-light me-0"><i class="fas fa-envelope text-primary me-2"></i>$SiteConfig.ContactEmail</a>
                <% end_if %>
            </div>
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-flex align-items-center justify-content-end">
                <% include Socials LinkClass="btn btn-light btn-square border rounded-circle nav-fill me-3" %>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
        <a href="$BaseHref" class="navbar-brand p-0">
          <img src="$resourceURL('app/images/logo_transparent.png')" alt="Intergral Security" style="max-height: 80px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="fa fa-bars" aria-hidden="true"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <% loop $Menu(1) %>
                    <% if $Children %>
                        <div class="nav-item dropdown">
                            <a href="$Link" class="nav-link dropdown-toggle<% if $isSection %> active<% end_if %>" data-bs-toggle="dropdown" aria-expanded="false">$MenuTitle</a>
                            <div class="dropdown-menu m-0">
                                <a href="$Link" class="dropdown-item">All $MenuTitle</a>
                                <% loop $Children %>
                                    <a href="$Link" class="dropdown-item<% if $isCurrent %> active<% end_if %>">$MenuTitle</a>
                                <% end_loop %>
                            </div>
                        </div>
                    <% else %>
                        <a href="$Link" class="nav-item nav-link<% if $isCurrent || $isSection %> active<% end_if %>">$MenuTitle</a>
                    <% end_if %>
                <% end_loop %>
            </div>
        </div>
    </nav>
</div>
<!-- Navbar End -->