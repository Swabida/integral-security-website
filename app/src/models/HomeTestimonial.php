<?php

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

/**
 * A client testimonial, edited on the Home page and also shown on the Services page.
 */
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
        'Photo'    => Image::class,
    ];

    private static $owns = ['Photo'];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'ClientName' => 'Client Name',
        'Company'    => 'Company',
        'SortOrder'  => 'Order',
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
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }
}
