<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

class ContactUsPage extends Page
{
    private static $table_name = 'ContactUsPage';

    private static $db = [
        // Left card
        'InfoLabel'       => 'Varchar(100)',
        'InfoHeading'     => 'Varchar(255)',
        'InfoDescription' => 'Text',

        // Right form header
        'FormLabel'       => 'Varchar(100)',

        // Map
        'MapEmbedURL'     => 'Text',
    ];

    private static $defaults = [
        'InfoLabel'   => 'Contact Info',
        'InfoHeading' => 'Get in Touch',
        'FormLabel'   => 'Contact Form',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.ContactInfo', [
            TextField::create('InfoLabel', 'Small Label'),
            TextField::create('InfoHeading', 'Heading'),
            TextareaField::create('InfoDescription', 'Description')->setRows(3),
            LiteralField::create('DetailsNote', '<p class="alert alert-info">Email, phone, address, business hours and social links are edited under Settings → Contact Details.</p>'),
            TextField::create('FormLabel', 'Form Small Label'),
        ]);

        $fields->addFieldsToTab('Root.Map', [
            TextareaField::create('MapEmbedURL', 'Google Maps Embed URL')
                ->setRows(3)
                ->setDescription('Paste the src="..." URL from Google Maps embed code.'),
        ]);

        return $fields;
    }
}
