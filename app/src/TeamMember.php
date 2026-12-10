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
        'Name'       => 'Varchar(100)',
        'Role'       => 'Varchar(100)',
        'Bio1'       => 'Text',
        'Bio2'       => 'Text',
        'SortOrder'  => 'Int',
    ];

    private static $has_one = [
        'Photo'    => Image::class,
        'HomePage' => HomePage::class,
        'AboutUsPage' => AboutUsPage::class,
    ];

    private static $owns = ['Photo'];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Name' => 'Name',
        'Role' => 'Role',
        'Bio1' => 'Biography Paragraph 1',
        'Bio2' => 'Biography Paragraph 2',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            UploadField::create('Photo', 'Photo')->setFolderName('Team'),
            TextField::create('Name', 'Name'),
            TextField::create('Role', 'Role'),
            TextareaField::create('Bio1', 'Biography Paragraph 1')->setRows(4),
            TextareaField::create('Bio2', 'Biography Paragraph 2')->setRows(4),
            TextField::create('SortOrder', 'Sort Order')
        );
    }
}