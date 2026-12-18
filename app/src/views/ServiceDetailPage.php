<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

class ServiceDetailPage extends Page
{
    private static $table_name = 'ServiceDetailPage';

    private static $db = [
        'Heading'          => 'Varchar(255)',
        'ShortDescription' => 'Text',
    ];

    private static $has_many = [
        'FeatureBoxes' => ServiceFeature::class,
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.SubServices', [
            TextField::create('Heading', 'Heading')
                ->setDescription('Main heading on this page. Leave blank to use the page title.'),
            TextareaField::create('ShortDescription', 'Short Description')
                ->setRows(3)
                ->setDescription('Shown under the heading.'),
            GridField::create(
                'FeatureBoxes',
                'Feature Boxes',
                $this->FeatureBoxes(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);

        return $fields;
    }
}
