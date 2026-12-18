<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\TextField;

class ServicesPage extends Page
{
    private static $table_name = 'ServicesPage';

    private static $db = [
        'ServicesSubtitle' => 'Varchar(100)',
        'ServicesHeading'  => 'Varchar(255)',
    ];

    // Service cards are edited here; the first 6 are also shown on the Home page.
    private static $has_many = [
        'Services' => Service::class,
    ];

    private static $defaults = [
        'ServicesSubtitle' => 'What We Do',
        'ServicesHeading'  => 'Our Services',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.Main', [
            TextField::create('ServicesSubtitle', 'Small Label'),
            TextField::create('ServicesHeading', 'Main Heading'),
        ], 'Content');

        $fields->addFieldToTab('Root.ServiceCards', GridField::create(
            'Services',
            'Services (the first 6 are also shown on the Home page)',
            $this->Services(),
            GridFieldConfig_RecordEditor::create()
        ));

        return $fields;
    }
}
