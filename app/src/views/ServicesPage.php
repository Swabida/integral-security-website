<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;

class ServicesPage extends Page
{
    private static $table_name = 'ServicesPage';

    private static $db = [
        'HeaderTitle'     => 'Varchar(255)',
        'HeaderHome'      => 'Varchar(50)',
        'ServicesSubtitle'    => 'Varchar(100)',
        'ServicesHeading'     => 'Varchar(255)',
        'TestimonialTitle'    => 'Varchar(100)',
        'TestimonialSubtitle' => 'Varchar(100)',
    ];

    private static $has_many = [
        'Services'     => Service::class,
        'HomeTestimonials' => HomeTestimonial::class,
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        // Breadcrumb
        $fields->addFieldsToTab('Root.Header', [
            TextField::create('HeaderTitle', 'Header Title')
                ->setValue('Our Services'),
            TextField::create('HeaderHome', 'Header Home Label')
                ->setValue('Home'),
        ]);

        // Section header
        $fields->addFieldsToTab('Root.Main', [
            TextField::create('ServicesSubtitle', 'Small Label')
                ->setValue('What We Do'),
            TextField::create('ServicesHeading', 'Main Heading')
                ->setValue('Our Services'),
        ], 'Content');

        // Service cards — add/remove services in CMS
        $fields->addFieldToTab('Root.ServiceCards',
            GridField::create(
                'Services',
                'Services (click "Add Service" to add a new one)',
                $this->Services(),
                GridFieldConfig_RecordEditor::create()
            )
        );

        // Testimonials — add/remove testimonials in CMS
        $fields->addFieldsToTab('Root.Testimonials', [
            TextField::create('TestimonialTitle', 'Title Label')
                ->setValue('Testimonial'),
            TextField::create('TestimonialSubtitle', 'Subtitle Label')
                ->setValue('What Our Client Say'),
        ]);

        $fields->addFieldToTab('Root.Testimonials',
            GridField::create(
                'HomeTestimonials',
                'Testimonials (click "Add Testimonial" to add a new one)',
                $this->HomeTestimonials(),
                GridFieldConfig_RecordEditor::create()
            )
        );

        return $fields;
    }
}