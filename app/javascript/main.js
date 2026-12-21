(function ($) {
    "use strict";

    // Hide the loading spinner once scripts have run
    $('#spinner').removeClass('show');

    // Scroll-in animations. Re-check positions once images have loaded, as
    // layout shifts can leave elements below the fold un-animated.
    var wow = new WOW();
    wow.init();
    $(window).on('load', function () {
        wow.sync();
    });

    // Sticky navbar and back-to-top button
    var $navbar = $('.navbar');
    var $backToTop = $('.back-to-top');
    $(window).on('scroll', function () {
        var scrollTop = $(this).scrollTop();
        $navbar.toggleClass('sticky-top shadow-sm', scrollTop > 45);
        if (scrollTop > 300) {
            $backToTop.fadeIn('slow');
        } else {
            $backToTop.fadeOut('slow');
        }
    });

    $backToTop.on('click', function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    var navArrows = [
        '<i class="fas fa-arrow-left" aria-hidden="true"></i><span class="visually-hidden">Previous</span>',
        '<i class="fas fa-arrow-right" aria-hidden="true"></i><span class="visually-hidden">Next</span>'
    ];

    // Hero carousel
    $('.header-carousel').owlCarousel({
        animateOut: 'slideOutDown',
        items: 1,
        autoplay: true,
        smartSpeed: 1000,
        dots: false,
        loop: true,
        nav: true,
        navText: navArrows
    });

    // Testimonial carousel
    $('.testimonial-carousel').owlCarousel({
      items: 1,
      loop: true,
      nav: true,
      dots: true,
      autoWidth: false,
      stagePadding: 0,
      margin: 0,
      responsive: {
          0:   { items: 1 },
          576: { items: 1 },
          768: { items: 1 },
          992: { items: 1 },
          1200: { items: 1 }
        },
        onResized: function () {
          this.refresh();
        }
    });

})(jQuery);
