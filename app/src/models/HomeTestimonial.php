<?php

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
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
        // 1–5 stars; 0 means no rating is shown.
        'Rating'     => 'Int',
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
        'Rating'     => 'Rating',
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
            DropdownField::create('Rating', 'Rating (stars)', array_combine(range(1, 5), range(1, 5)))
                ->setEmptyString('No rating')
                ->setDescription('Leave as "No rating" to hide the stars.'),
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }

    /**
     * The rating clamped to 0–5.
     */
    public function getStarCount(): int
    {
        return max(0, min(5, (int) $this->Rating));
    }

    /**
     * Five stars for the template, each marked filled or empty, or an empty
     * list when no rating is set.
     */
    public function getRatingStars(): ArrayList
    {
        $rating = $this->getStarCount();
        $stars = ArrayList::create();
        if ($rating === 0) {
            return $stars;
        }
        for ($i = 1; $i <= 5; $i++) {
            $stars->push(ArrayData::create(['Filled' => $i <= $rating]));
        }
        return $stars;
    }
}
