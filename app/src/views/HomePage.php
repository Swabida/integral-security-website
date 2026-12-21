<?php

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

class HomePage extends Page
{
    private static $table_name = 'HomePage';

    private static $db = [
        'Hero1Title'       => 'Varchar(255)',
        'Hero1Subtitle'    => 'Varchar(255)',
        'Hero2Title'       => 'Varchar(255)',
        'Hero2Subtitle'    => 'Varchar(255)',
        'ServicesSubtitle' => 'Varchar(100)',
        'ServicesHeading'  => 'Varchar(255)',
        'AboutSubtitle'    => 'Varchar(100)',
        'AboutHeading'     => 'Varchar(255)',
        'AboutParagraph1'  => 'Text',
        'AboutParagraph2'  => 'Text',
        'AboutParagraph3'  => 'Text',
        'ValuesHeading'    => 'Varchar(100)',
        'TestimonialTitle'=> 'Varchar(255)',
        'TestimonialSubTitle'=> 'Varchar(255)',
    ];

    private static $has_one = [
        'HeroImage1' => Image::class,
        'HeroImage2' => Image::class,
    ];

    // Testimonials are edited here and also shown on the Services page.
    private static $has_many = [
        'HomeTestimonials' => HomeTestimonial::class,
    ];

    private static $owns = [
        'HeroImage1',
        'HeroImage2',
        'HomeTestimonials',
    ];

    private static $defaults = [
        'Hero1Title'       => 'Intergral Security',
        'Hero1Subtitle'    => 'Cybersecurity Advisory Delivering Comprehensive Services',
        'Hero2Title'       => 'Intergral Security',
        'Hero2Subtitle'    => 'Cybersecurity Advisory Delivering Comprehensive Services',
        'ServicesSubtitle' => 'What We Do',
        'ServicesHeading'  => 'Our Services',
        'AboutSubtitle'    => 'Who We Are',
        'ValuesHeading'      => 'Our Values',
        'TestimonialTitle'   => 'Testimonial',
        'TestimonialSubTitle'=> 'What Our Clients Say',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->addFieldsToTab('Root.Hero', [
            TextField::create('Hero1Title', 'Slide 1 — Title'),
            TextField::create('Hero1Subtitle', 'Slide 1 — Subtitle'),
            UploadField::create('HeroImage1', 'Slide 1 — Background Image')
                ->setFolderName('Hero'),
            TextField::create('Hero2Title', 'Slide 2 — Title'),
            TextField::create('Hero2Subtitle', 'Slide 2 — Subtitle'),
            UploadField::create('HeroImage2', 'Slide 2 — Background Image')
                ->setFolderName('Hero'),
        ]);

        $fields->addFieldsToTab('Root.Services', [
            TextField::create('ServicesSubtitle', 'Small Label'),
            TextField::create('ServicesHeading', 'Main Heading'),
            LiteralField::create('ServicesNote', '<p class="alert alert-info">The first 6 services from the Services page are shown. Edit them on the Services page.</p>'),
        ]);

        $fields->addFieldsToTab('Root.About', [
            TextField::create('AboutSubtitle', 'Small Label'),
            TextField::create('AboutHeading', 'Main Heading'),
            TextareaField::create('AboutParagraph1', 'Paragraph 1')->setRows(3),
            TextareaField::create('AboutParagraph2', 'Paragraph 2')->setRows(3),
            TextareaField::create('AboutParagraph3', 'Paragraph 3')->setRows(3),
            TextField::create('ValuesHeading', 'Values Heading'),
            LiteralField::create('ValuesNote', '<p class="alert alert-info">Values and team members are edited on the About Us page.</p>'),
        ]);
        $fields->addFieldsToTab('Root.Testimonials', [
            TextField::create('TestimonialTitle', 'Testimonial Heading')
                ->setDescription('e.g. "Testimonials"'),
            TextField::create('TestimonialSubTitle', 'Testimonial Sub Title')
                ->setDescription('e.g. "What Our Clients Say"'),
        ]);

        $fields->addFieldToTab('Root.Testimonials', GridField::create(
            'HomeTestimonials',
            'Testimonials (also shown on the Services page)',
            $this->HomeTestimonials(),
            GridFieldConfig_RecordEditor::create()
        ));

        return $fields;
    }
}
