<?php

namespace {

    use SilverStripe\CMS\Controllers\ContentController;
    use SilverStripe\Model\List\ArrayList;
    use SilverStripe\Model\List\SS_List;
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

            // Third-party CSS first, then the site's modules in cascade order
            // (one file per section; later files may build on earlier ones).
            $modules = [
                'base', 'header', 'hero', 'page-header', 'services', 'service-detail',
                'about', 'team', 'testimonials', 'contact', 'footer',
            ];
            Requirements::combine_files('common.min.css', array_merge(
                [
                    $css . 'vendor/bootstrap.min.css',
                    $css . 'vendor/animate.min.css',
                    $css . 'vendor/owl.carousel.min.css',
                ],
                array_map(fn ($module) => $css . 'site/' . $module . '.css', $modules)
            ));

            Requirements::combine_files('common.min.js', [
                $js . 'wow.min.js',
                $js . 'owl.carousel.min.js',
                $js . 'main.js',
            ]);

            Requirements::set_force_js_to_bottom(true);
        }

        /*
         * Shared content. Each list is edited on one page in the CMS and can be
         * shown on any page through these methods.
         */

        /** Service cards, edited on the Services page. */
        public function SiteServices(): SS_List
        {
            $page = $this->ServicesHolder();
            return $page ? $page->Services() : ArrayList::create();
        }

        /** Company values, edited on the About Us page. */
        public function SiteValues(): SS_List
        {
            $page = AboutUsPage::get()->first();
            return $page ? $page->HomeValues() : ArrayList::create();
        }

        /** Team members, edited on the About Us page. */
        public function SiteTeamMembers(): SS_List
        {
            $page = AboutUsPage::get()->first();
            return $page ? $page->TeamMembers() : ArrayList::create();
        }

        /** Client testimonials, edited on the Home page. */
        public function SiteTestimonials(): SS_List
        {
            $page = HomePage::get()->first();
            return $page ? $page->HomeTestimonials() : ArrayList::create();
        }

        /** The Services page, for links to the full list. */
        public function ServicesHolder(): ?ServicesPage
        {
            return ServicesPage::get()->first();
        }

        /** All service detail pages, for the footer and navigation. */
        public function ServiceDetailPages(): SS_List
        {
            return ServiceDetailPage::get()->filter('ShowInMenus', true);
        }
    }
}
