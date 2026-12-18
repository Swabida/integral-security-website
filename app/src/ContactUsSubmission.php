<?php

use SilverStripe\ORM\DataObject;

class ContactUsSubmission extends DataObject
{
    private static $table_name = 'ContactUsSubmission';

    private static $db = [
        'Name'    => 'Varchar(100)',
        'Email'   => 'Varchar(255)',
        'Message' => 'Text',
        // Whether the notification email to staff was sent successfully.
        'EmailSent' => 'Boolean',
    ];

    private static $default_sort = 'Created DESC';

    private static $summary_fields = [
        'Name'               => 'Name',
        'Email'              => 'Email',
        'Message.Summary'    => 'Message',
        'Created.Nice'       => 'Date Received',
        'EmailSent.Nice'     => 'Email Sent',
    ];

    private static $searchable_fields = [
        'Name',
        'Email',
        'Message',
    ];

    // Submissions come from the public form; they are only read and deleted in the CMS.
    public function canCreate($member = null, $context = [])
    {
        return false;
    }

    public function canEdit($member = null)
    {
        return false;
    }
}
