
<?php

use SilverStripe\ORM\DataObject;

class ContactUsSubmission extends DataObject
{
    private static $db = [
        'Name' => 'Varchar(255)',
        'Email' => 'Varchar(255)',
        'Phone' => 'Varchar(50)',
        'Subject' => 'Varchar(255)',
        'Message' => 'Text',
    ];

    private static $summary_fields = [
        'Name' => 'Name',
        'Email' => 'Email',
        'Subject' => 'Subject',
        'Created' => 'Date Received',
    ];
}