<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class Service extends DataObject
{
    private static $table_name = 'Service';

    private static $db = [
        'Title'       => 'Varchar(255)',
        'Description' => 'Text',
        'IconSVG'     => 'Text',
        'Link'        => 'Varchar(255)',
        'SortOrder'   => 'Int',
    ];

    private static $has_one = [
        'ServicesPage' => ServicesPage::class,
        'ServiceDetailPage' => ServiceDetailPage::class,
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title'       => 'Title',
        'Description' => 'Description',
        'Link'        => 'Link',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('IconSVG', 'Icon SVG')
                ->setRows(5)
                ->setDescription('Paste the full <svg>...</svg> code'),

            TextField::create('Title', 'Title'),

            TextareaField::create('Description', 'Description')
                ->setRows(3),

            TextField::create('Link', 'Link')
                ->setDescription('e.g. /services/architecture-advisory'),

            TextField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }
}
