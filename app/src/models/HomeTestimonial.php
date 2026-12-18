<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class HomeTestimonial extends DataObject
{
    private static $table_name = 'HomeTestimonial';

    private static $db = [
        'Quote'          => 'Text',
        'ClientName'     => 'Varchar(100)',
        'Role'           => 'Varchar(100)',
        'Company'        => 'Varchar(100)',
        'SortOrder'      => 'Int',
    ];

    private static $has_one = [
        'HomePage'     => HomePage::class,
        'ServicesPage' => ServicesPage::class,
        'Photo'        => Image::class,
    ];

    private static $owns = ['Photo'];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'ClientName' => 'Client Name',
        'Company'    => 'Company',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            UploadField::create('Photo', 'Profile Photo')
                ->setFolderName('Testimonials'),
            TextareaField::create('Quote', 'Quote')->setRows(4),
            TextField::create('ClientName', 'Client Name'),
            TextField::create('Role', 'Client Role'),
            TextField::create('Company', 'Client Company'),
            TextField::create('SortOrder', 'Sort Order')
        );
    }
}