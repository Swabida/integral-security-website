<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;

class AboutUsPage extends Page
{
    private static $table_name = 'AboutUsPage';

    private static $db = [
        // Page header
        'HeaderTitle'    => 'Varchar(255)',
        'HeaderHome'     => 'Varchar(50)',
        'AboutSubtitle'  => 'Varchar(255)',
        'AboutHeading'   => 'Varchar(255)',
        'AboutParagraph1' => 'Text',
        'AboutParagraph2' => 'Text',
        'AboutParagraph3' => 'Text',
        'ValuesHeading'  => 'Varchar(100)',

        // Team section
        'TeamSubtitle'   => 'Varchar(100)',
    ];

    private static $has_many = [
        'HomeValues'  => HomeValue::class,
        'TeamMembers' => TeamMember::class,
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        // Header tab
        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderTitle', 'Header Title')->setValue('About Us'),
            TextField::create('HeaderHome', 'Header Home Label')->setValue('Home'),
        ]);

        // About tab
        $fields->addFieldsToTab('Root.About', [
            TextField::create('AboutSubtitle', 'Small Label')->setValue('WHO ARE WE'),
            TextField::create('AboutHeading', 'Main Heading'),
            TextareaField::create('AboutParagraph1', 'Paragraph 1')->setRows(3),
            TextareaField::create('AboutParagraph2', 'Paragraph 2')->setRows(3),
            TextareaField::create('AboutParagraph3', 'Paragraph 3')->setRows(3),
            TextField::create('ValuesHeading', 'Values Heading')->setValue('Our Values'),
            GridField::create(
                'HomeValues', 'Values (click Add Value to add a new one)',
                $this->HomeValues(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);
    
        // Team tab
        $fields->addFieldsToTab('Root.Team', [
            TextField::create('TeamSubtitle', 'Team Subtitle')->setValue('Meet our team'),
            GridField::create(
                'TeamMembers', 'Team Members (click Add Team Member to add a new one)',
                $this->TeamMembers(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);

        return $fields;
    }
}