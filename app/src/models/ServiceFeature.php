<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class ServiceFeature extends DataObject
{
    private static $table_name = 'ServiceFeature';

    private static $db = [
        'IconSVG'   => 'Text',           // The icon for this specific box
        'Title'     => 'Varchar(100)',   // The box title
        'Text'      => 'Text',           // The box description
        'SortOrder' => 'Int',            // To control the order
    ];

    private static $has_one = [
        'ServiceDetailPage' => ServiceDetailPage::class,
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title' => 'Title',
        'Text'  => 'Text',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('IconSVG', 'Icon SVG Code')
                ->setRows(4)
                ->setDescription('Paste the full <svg>...</svg> code for this box.'),
            TextField::create('Title', 'Box Title'),
            TextareaField::create('Text', 'Box Text')->setRows(3),
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }
}