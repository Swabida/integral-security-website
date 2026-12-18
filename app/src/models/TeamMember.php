<?php

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

/**
 * A team member, edited on the About Us page and also shown on the Home page.
 */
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
        'Photo'       => Image::class,
        'AboutUsPage' => AboutUsPage::class,
    ];

    private static $owns = ['Photo'];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Name'      => 'Name',
        'Role'      => 'Role',
        'SortOrder' => 'Order',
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
                ->setDescription('Optional. If set, "Read About" links here instead of opening the bio in a popup.'),
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }
}
