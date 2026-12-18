<?php

namespace {

    use SilverStripe\CMS\Controllers\ContentController;
    use SilverStripe\View\Requirements;

    class PageController extends ContentController
    {
        private static $allowed_actions = [];

        protected function init()
        {
            parent::init();

            // Site CSS/JS live in app/css and app/javascript and are exposed to
            // public/_resources by `composer vendor-expose`. jQuery and the Bootstrap
            // bundle are loaded from a CDN in Page.ss before these files.
            $css = 'app/css/';
            $js = 'app/javascript/';

            Requirements::combine_files('common.min.css', [
                $css . 'bootstrap.min.css',
                $css . 'animate.min.css',
                $css . 'owl.carousel.min.css',
                $css . 'style.css',
            ]);

            Requirements::combine_files('common.min.js', [
                $js . 'wow.min.js',
                $js . 'easing.min.js',
                $js . 'waypoints.min.js',
                $js . 'owl.carousel.min.js',
                $js . 'main.js',
            ]);

            Requirements::set_force_js_to_bottom(true);
        }
    }
}
