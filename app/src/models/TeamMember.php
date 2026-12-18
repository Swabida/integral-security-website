<?php

use SilverStripe\ORM\DataObject;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TextareaField;

class TeamMember extends DataObject
{
    private static $table_name = 'TeamMember';

    private static $db = [
        'Name'      => 'Varchar(100)',
        'Role'      => 'Varchar(100)',
        'Bio1'      => 'Text',
        'Bio2'      => 'Text',
        'BioLink'   => 'Varchar(255)',
        'SortOrder' => 'Int',
    ];

    private static $has_one = [
        'Photo'    => Image::class,
        'HomePage' => HomePage::class,
        'AboutUsPage'=> AboutUsPage::class, 
    ];

    private static $owns = ['Photo'];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Name' => 'Name',
        'Role' => 'Role',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            UploadField::create('Photo', 'Profile Photo')
                ->setFolderName('Team'),
            TextField::create('Name', 'Full Name'),
            TextField::create('Role', 'Role / Position'),
            TextareaField::create('Bio1', 'Full Bio Paragraph 1')->setRows(4),
            TextareaField::create('Bio2', 'Full Bio Paragraph 2')->setRows(4),
            TextField::create('BioLink', 'Read More Link')
                ->setDescription('e.g. /about-us or /team/robert-maxted'),
            TextField::create('SortOrder', 'Sort Order')
        );
    }
}