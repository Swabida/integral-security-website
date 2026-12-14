<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;

class ServiceDetailPage extends Page
{
    private static $table_name = 'ServiceDetailPage';

    private static $db = [
        'Heading' => 'Varchar(255)',
        'ShortDescription' => 'Text',
    ];

    private static $has_many = [
        'FeatureBoxes' => ServiceFeature::class,
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        // Add everything to the Main tab in this exact order:
        $fields->addFieldsToTab('Root.SubServices', [

            // 1. Short Description
            TextareaField::create('Heading', 'Heading')
                ->setDescription('The main heading for the service detail page.'),

            TextareaField::create('ShortDescription', 'Short Description')
                ->setRows(3)
                ->setDescription('Shown on the Services page card and in the heading.'),

            // 2. Feature Boxes GridField
            GridField::create(
                'FeatureBoxes',
                'Feature Boxes (click "Add Box" to add a new one)',
                $this->FeatureBoxes(),
                GridFieldConfig_RecordEditor::create()
            )

        ], 'Content'); // 'Content' makes sure it inserts below the main Content editor

        return $fields;
    }
}
