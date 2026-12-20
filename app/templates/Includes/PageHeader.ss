<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h1 class="text-white display-3 mb-4 wow fadeInDown" data-wow-delay="0.1s">$Title</h1>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="$BaseHref">Home</a></li>
            <% loop $BreadcrumbItems %>
                <% if $IsLast %>
                    <li class="breadcrumb-item active text-primary">$MenuTitle</li>
                <% else %>
                    <li class="breadcrumb-item"><a href="$Link">$MenuTitle</a></li>
                <% end_if %>
            <% end_loop %>
        </ol>
    </div>
</div>
<!-- Header End -->
