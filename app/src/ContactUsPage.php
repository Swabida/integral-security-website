<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class ContactUsPage extends Page
{
    private static $table_name = 'ContactUsPage';

    private static $db = [
        'HeaderTitle'    => 'Varchar(255)',
        'HeaderHome'     => 'Varchar(50)',
        'AddressText'    => 'Text',
        'Phone1'         => 'Varchar(50)',
        'Email1'         => 'Varchar(100)',
        'BusinessDays'   => 'Varchar(100)',
        'BusinessHours'  => 'Varchar(100)',
        'FacebookURL'    => 'Varchar(255)',
        'TwitterURL'     => 'Varchar(255)',
        'InstagramURL'   => 'Varchar(255)',
        'LinkedInURL'    => 'Varchar(255)',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderTitle', 'Header Title')->setValue('Contact Us'),
            TextField::create('HeaderHome', 'Home Label')->setValue('Home'),
        ]);

        $fields->addFieldsToTab('Root.ContactInfo', [
            TextareaField::create('AddressText', 'Address')->setRows(2),
            TextField::create('Phone1', 'Phone Number'),
            TextField::create('Email1', 'Email Address'),
            TextField::create('BusinessDays', 'Business Days')->setValue('Monday-Friday'),
            TextField::create('BusinessHours', 'Business Hours')->setValue('9:00 AM - 6:00 PM'),
        ]);

        $fields->addFieldsToTab('Root.Socials', [
            TextField::create('FacebookURL', 'Facebook URL'),
            TextField::create('LinkedInURL', 'LinkedIn URL'),
            TextField::create('InstagramURL', 'Instagram URL'),
            TextField::create('TwitterURL', 'Twitter URL'),
        ]);

        return $fields;
    }
}