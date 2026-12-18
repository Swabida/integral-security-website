<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

/**
 * A company value, edited on the About Us page and also shown on the Home page.
 */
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
        'AboutUsPage' => AboutUsPage::class,
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title'     => 'Title',
        'Text'      => 'Text',
        'SortOrder' => 'Order',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('IconSVG', 'Icon SVG Code')
                ->setRows(4)
                ->setDescription('Paste an SVG icon (optional). Leave blank for the default hourglass.'),
            TextField::create('Title', 'Title'),
            TextareaField::create('Text', 'Text')->setRows(3),
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }
}
