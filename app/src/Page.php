<?php


use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\View\Requirements;

class Page extends SiteTree
{
    public function init()
    {
        parent::init();

        Requirements::css('themes/css/style.css');
        Requirements::css('themes/css/bootstrap.min.css');
       
    }
}
