<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class ContactUsPage extends Page
{
    private static $table_name = 'ContactUsPage';

    private static $db = [
        'HeaderTitle'   => 'Varchar(255)',
        'HeaderHome'    => 'Varchar(50)',
        'FormHeading'   => 'Varchar(255)',

        // Contact Info
        'AddressLabel'  => 'Varchar(100)',
        'AddressText'   => 'Text',
        'PhoneLabel'    => 'Varchar(100)',
        'Phone1'        => 'Varchar(50)',
        'Phone2'        => 'Varchar(50)',
        'EmailLabel'    => 'Varchar(100)',
        'Email1'        => 'Varchar(100)',
        'Email2'        => 'Varchar(100)',

        // Social Links
        'FacebookURL'   => 'Varchar(255)',
        'TwitterURL'    => 'Varchar(255)',
        'InstagramURL'  => 'Varchar(255)',
        'LinkedInURL'   => 'Varchar(255)',

        // Map
        'MapEmbedURL'   => 'Text',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderTitle', 'Header Title')->setValue('Contact Us'),
            TextField::create('HeaderHome', 'Header Home Label')->setValue('Home'),
        ]);

        $fields->addFieldsToTab('Root.Main', [
            TextField::create('FormHeading', 'Form Heading')->setValue('Get in Touch'),
        ], 'Content');

        $fields->addFieldsToTab('Root.ContactInfo', [
            TextField::create('AddressLabel', 'Address Label')->setValue('Addresses'),
            TextareaField::create('AddressText', 'Address Text')->setRows(2),
            TextField::create('PhoneLabel', 'Phone Label')->setValue('Mobile'),
            TextField::create('Phone1', 'Phone 1'),
            TextField::create('Phone2', 'Phone 2'),
            TextField::create('EmailLabel', 'Email Label')->setValue('Email'),
            TextField::create('Email1', 'Email 1'),
            TextField::create('Email2', 'Email 2'),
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
                ->setDescription('Paste the src="..." URL from Google Maps'),
        ]);

        return $fields;
    }
}