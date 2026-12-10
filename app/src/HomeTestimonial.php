<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class HomeTestimonial extends DataObject
{
    private static $table_name = 'HomeTestimonial';

    private static $db = [
        'Quote'      => 'Text',
        'ClientName' => 'Varchar(100)',
        'Role'       => 'Varchar(100)',
        'Company'    => 'Varchar(100)',
        'SortOrder'  => 'Int',
    ];

    private static $has_one = [
        'HomePage' => HomePage::class,
        'ServicesPage' => ServicesPage::class,

    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Quote'      => 'Quote',
        'ClientName' => 'Client Name',
        'Role'       => 'Role',
        'Company'    => 'Company',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('Quote', 'Quote')->setRows(3),
            TextField::create('ClientName', 'Client Name'),
            TextField::create('Role', 'Client Role'),
            TextField::create('Company', 'Client Company'),
            TextField::create('SortOrder', 'Sort Order')
        );
    }
}