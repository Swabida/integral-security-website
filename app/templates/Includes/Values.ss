<% if $SiteValues %>
<!-- Our Values -->
<div class="mt-5">
    <div class="text-center mb-5">
        <h2 class="orange fw-normal" style="font-family: 'Playfair Display', serif;">$ValuesHeading</h2>
    </div>

    <div class="row g-4 justify-content-center">
        <% loop $SiteValues %>
            <div class="col-md-6 col-lg-4">
                <div class="value-card h-100 w-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="value-icon">
                            <% if $IconSVG %>
                                $IconSVG.RAW
                            <% else %>
                                <i class="fas fa-hourglass-half"></i>
                            <% end_if %>
                        </div>
                        <span class="value-number">$Pos</span>
                    </div>
                    <h4 class="value-title mb-3">$Title</h4>
                    <p class="value-text mb-0">$Text</p>
                </div>
            </div>
        <% end_loop %>
    </div>
</div>
<!-- End Our Values -->
<% end_if %>
