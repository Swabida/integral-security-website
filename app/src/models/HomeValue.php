<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class HomeValue extends DataObject
{
    private static $table_name = 'HomeValue';

    private static $db = [
        'IconSVG'   => 'Text',
        'Title'     => 'Varchar(100)',
        'Text'      => 'Text',
        'SortOrder' => 'Int',
    ];

    private static $has_one = [
        'HomePage'    => HomePage::class,
        'AboutUsPage' => AboutUsPage::class,
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'IconSVG'  =>'Icon',
        'Title' => 'Title',
        'Text'  => 'Text',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('IconSVG', 'Icon SVG Code')
                ->setRows(4)
                ->setDescription('Paste an SVG icon (optional). Leave blank for default hourglass.'),
            TextField::create('Title', 'Title'),
            TextareaField::create('Text', 'Text')->setRows(3),
            TextField::create('SortOrder', 'Sort Order')
        );
    }
}