<% if $SiteTeamMembers %>
<!-- Team Start -->
<div class="container-fluid team<% if $Variant %> team-$Variant<% end_if %> py-5">
    <div class="container py-5">
        <div class="section-title text-center mb-5">
            <div class="sub-style d-inline-block">
                <h5 class="sub-title mb-2">$Label</h5>
            </div>
            <h2 class="display-5 fw-normal" style="font-family: 'Playfair Display', serif;">
                Meet the minds behind the company
            </h2>
        </div>

        <div class="row g-5 justify-content-center text-center">
            <% loop $SiteTeamMembers %>
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="team-profile">

                        <div class="team-photo-wrap mb-4">
                            <% if $Photo %>
                                <img src="$Photo.Fill(260,260).URL" alt="$Name" class="team-photo">
                            <% else %>
                                <div class="team-photo-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            <% end_if %>
                        </div>

                        <p class="team-role-text mb-1">$Role</p>
                        <h4 class="team-name-text mb-3">$Name</h4>

                        <% if $BioLink %>
                            <a href="$BioLink" class="btn btn-outline-dark rounded-pill px-4 py-2 team-read-btn">
                                Read About <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        <% else_if $Bio1 %>
                            <button type="button" class="btn btn-outline-dark rounded-pill px-4 py-2 team-read-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#teamModal{$ID}">
                                Read About <i class="fas fa-arrow-right ms-1"></i>
                            </button>

                            <!-- Modal with full bio -->
                            <div class="modal fade" id="teamModal{$ID}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header border-0">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center px-4 pb-5">
                                            <% if $Photo %>
                                                <img src="$Photo.Fill(140,140).URL" alt="$Name" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;">
                                            <% end_if %>
                                            <p class="text-uppercase text-muted small mb-1" style="letter-spacing:2px;">$Role</p>
                                            <h3 class="mb-4" style="font-family:'Playfair Display',serif;">$Name</h3>
                                            <p class="text-start text-muted">$Bio1</p>
                                            <% if $Bio2 %>
                                                <p class="text-start text-muted">$Bio2</p>
                                            <% end_if %>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <% end_if %>

                    </div>
                </div>
            <% end_loop %>
        </div>
    </div>
</div>
<!-- Team End -->
<% end_if %>
