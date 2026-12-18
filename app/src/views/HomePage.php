<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;

class HomePage extends Page
{
    private static $table_name = 'HomePage';

    private static $db = [
        'Hero1Title'          => 'Varchar(255)',
        'Hero1Subtitle'       => 'Varchar(255)',
        'Hero2Title'          => 'Varchar(255)',
        'Hero2Subtitle'       => 'Varchar(255)',
        'ServicesSubtitle'    => 'Varchar(100)',
        'ServicesHeading'     => 'Varchar(255)',
        'AboutSubtitle'       => 'Varchar(100)',
        'AboutHeading'        => 'Varchar(255)',
        'AboutParagraph1'     => 'Text',
        'AboutParagraph2'     => 'Text',
        'AboutParagraph3'     => 'Text',
        'ValuesHeading'       => 'Varchar(100)',
        'TestimonialTitle'    => 'Varchar(100)',
        'TestimonialSubtitle' => 'Varchar(100)',
    ];

    private static $has_one = [
        'HeroImage1' => Image::class,
        'HeroImage2' => Image::class,
    ];

    private static $has_many = [
        'TeamMembers'      => TeamMember::class,
        'HomeValues'       => HomeValue::class,
        'HomeTestimonials' => HomeTestimonial::class,
    ];

    private static $owns = [
        'HeroImage1',
        'HeroImage2',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        // HERO TAB — text fields + background image uploads
        $fields->addFieldsToTab('Root.Hero', [
            TextField::create('Hero1Title', 'Slide 1 — Title')->setValue('Intergral Security'),
            TextField::create('Hero1Subtitle', 'Slide 1 — Subtitle')->setValue('Cybersecurity Advisory Delivering Comprehensive Services'),
            UploadField::create('HeroImage1', 'Slide 1 — Background Image')
                ->setFolderName('Hero')
                ->setDescription('Upload the background image for slide 1.'),

            TextField::create('Hero2Title', 'Slide 2 — Title')->setValue('Intergral Security'),
            TextField::create('Hero2Subtitle', 'Slide 2 — Subtitle')->setValue('Cybersecurity Advisory Delivering Comprehensive Services'),
            UploadField::create('HeroImage2', 'Slide 2 — Background Image')
                ->setFolderName('Hero')
                ->setDescription('Upload the background image for slide 2.'),
        ]);

        // SERVICES TAB
        $fields->addFieldsToTab('Root.Services', [
            TextField::create('ServicesSubtitle', 'Small Label')->setValue('What We Do'),
            TextField::create('ServicesHeading', 'Main Heading')->setValue('Our Services'),
        ]);

        // ABOUT TAB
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

        // TEAM TAB
        $fields->addFieldsToTab('Root.Team', [
            GridField::create(
                'TeamMembers',
                'Team Members (click Add Team Member to add a new one)',
                $this->TeamMembers(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);

        // TESTIMONIAL TAB
        $fields->addFieldsToTab('Root.Testimonial', [
            TextField::create('TestimonialTitle', 'Title Label')->setValue('Testimonial'),
            TextField::create('TestimonialSubtitle', 'Subtitle Label')->setValue('WHAT OUR CLIENT SAY'),
            GridField::create(
                'HomeTestimonials', 'Testimonials (click Add Testimonial to add a new one)',
                $this->HomeTestimonials(),
                GridFieldConfig_RecordEditor::create()
            ),
        ]);

        return $fields;
    }

    public function getHomeServices()
    {
        $servicesPage = ServicesPage::get()->first();
        return $servicesPage ? $servicesPage->Services()->limit(6) : [];
    }
}
