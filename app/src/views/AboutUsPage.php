<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

class AboutUsPage extends Page
{
    private static $table_name = 'AboutUsPage';

    private static $db = [
        'AboutSubtitle'   => 'Varchar(255)',
        'AboutHeading'    => 'Varchar(255)',
        'AboutParagraph1' => 'Text',
        'AboutParagraph2' => 'Text',
        'AboutParagraph3' => 'Text',
        'ValuesHeading'   => 'Varchar(100)',
    ];

    // Values and team members are edited here and also shown on the Home page.
    private static $has_many = [
        'HomeValues'  => HomeValue::class,
        'TeamMembers' => TeamMember::class,
    ];

    private static $owns = [
        'TeamMembers',
    ];

    private static $defaults = [
        'AboutSubtitle' => 'Who We Are',
        'ValuesHeading' => 'Our Values',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.About', [
            TextField::create('AboutSubtitle', 'Small Label'),
            TextField::create('AboutHeading', 'Main Heading'),
            TextareaField::create('AboutParagraph1', 'Paragraph 1')->setRows(3),
            TextareaField::create('AboutParagraph2', 'Paragraph 2')->setRows(3),
            TextareaField::create('AboutParagraph3', 'Paragraph 3')->setRows(3),
        ]);

        $fields->addFieldsToTab('Root.Values', [
            TextField::create('ValuesHeading', 'Values Heading'),
            GridField::create(
                'HomeValues',
                'Values (also shown on the Home page)',
                $this->HomeValues(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);

        $fields->addFieldToTab('Root.Team', GridField::create(
            'TeamMembers',
            'Team Members (also shown on the Home page)',
            $this->TeamMembers(),
            GridFieldConfig_RecordEditor::create()
        ));

        return $fields;
    }
}
