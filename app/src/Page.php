<?php

namespace {

    use SilverStripe\CMS\Model\SiteTree;

    class Page extends SiteTree
    {
        /**
         * Only auto-generate CMS fields for the core page fields. Page types add
         * their own fields and relation GridFields to named tabs explicitly, so
         * letting them be scaffolded too would show every field twice (once in
         * Main) and add an extra tab per relation.
         */
        private static array $scaffold_cms_fields_settings = [
            'includeRelations' => false,
            'restrictFields'   => ['Title', 'URLSegment', 'MenuTitle', 'Content'],
        ];
    }
}
