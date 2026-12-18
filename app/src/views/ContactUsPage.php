<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class ContactUsPage extends Page
{
    private static $table_name = 'ContactUsPage';

    private static $db = [
        'HeaderTitle'      => 'Varchar(255)',
        'HeaderHome'       => 'Varchar(50)',

        // Left card
        'InfoLabel'        => 'Varchar(100)',
        'InfoHeading'      => 'Varchar(255)',
        'InfoDescription'  => 'Text',
        'EmailLabel'       => 'Varchar(100)',
        'AddressLabel'     => 'Text',
        'PhoneLabel'       => 'Varchar(100)',

        // Right form header
        'FormLabel'        => 'Varchar(100)',

        // Socials
        'FacebookURL'      => 'Varchar(255)',
        'TwitterURL'       => 'Varchar(255)',
        'InstagramURL'     => 'Varchar(255)',
        'LinkedInURL'      => 'Varchar(255)',

        // Map
        'MapEmbedURL'      => 'Text',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderTitle', 'Page Title')->setValue('Contact Us'),
            TextField::create('HeaderHome', 'Home Label')->setValue('Home'),
        ]);

        $fields->addFieldsToTab('Root.LeftCard', [
            TextField::create('InfoLabel', 'Small Label')->setValue('Contact Info Section'),
            TextField::create('InfoHeading', 'Heading')->setValue('Get in Touch'),
            TextareaField::create('InfoDescription', 'Description')->setRows(3),
            TextField::create('EmailLabel', 'Email Address')->setValue('info@intergralsecurity.com'),
            TextareaField::create('AddressLabel', 'Address')->setRows(2),
            TextField::create('PhoneLabel', 'Phone Number'),
        ]);

        $fields->addFieldsToTab('Root.RightForm', [
            TextField::create('FormLabel', 'Form Small Label')->setValue('Contact Form'),
        ]);

        $fields->addFieldsToTab('Root.Socials', [
            TextField::create('FacebookURL', 'Facebook URL'),
            TextField::create('TwitterURL', 'Twitter / X URL'),
            TextField::create('InstagramURL', 'Instagram URL'),
            TextField::create('LinkedInURL', 'LinkedIn URL'),
        ]);

        $fields->addFieldsToTab('Root.Map', [
            TextareaField::create('MapEmbedURL', 'Google Maps Embed URL')
                ->setRows(3)
                ->setDescription('Paste the src="..." URL from Google Maps embed code.'),
        ]);

        return $fields;
    }
}