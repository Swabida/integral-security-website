<?php

use SilverStripe\Core\Extension;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;

/**
 * Site-wide contact details and social links, edited under Settings in the CMS
 * and used by the header, footer and Contact page.
 */
class SiteConfigExtension extends Extension
{
    private static $db = [
        'ContactEmail'  => 'Varchar(255)',
        'ContactPhone'  => 'Varchar(50)',
        'Address'       => 'Text',
        'BusinessHours' => 'Varchar(255)',
        'FacebookURL'   => 'Varchar(255)',
        'TwitterURL'    => 'Varchar(255)',
        'InstagramURL'  => 'Varchar(255)',
        'LinkedInURL'   => 'Varchar(255)',
    ];

    protected function updateCMSFields(FieldList $fields): void
    {
        $fields->addFieldsToTab('Root.ContactDetails', [
            EmailField::create('ContactEmail', 'Email Address')
                ->setDescription('Shown on the site, and where contact form messages are sent.'),
            TextField::create('ContactPhone', 'Phone Number'),
            TextareaField::create('Address', 'Address')->setRows(2),
            TextField::create('BusinessHours', 'Business Hours')
                ->setDescription('Optional, e.g. "Mon–Fri, 8am–5pm".'),
        ]);

        $fields->addFieldsToTab('Root.SocialLinks', [
            TextField::create('FacebookURL', 'Facebook URL'),
            TextField::create('TwitterURL', 'Twitter / X URL'),
            TextField::create('InstagramURL', 'Instagram URL'),
            TextField::create('LinkedInURL', 'LinkedIn URL'),
        ]);
    }

    /**
     * Phone number in a form usable in a tel: link (digits and leading +).
     */
    public function getContactPhoneLink(): string
    {
        return preg_replace('/(?!^\+)[^\d]/', '', trim((string) $this->getOwner()->ContactPhone));
    }

    public function getHasSocialLinks(): bool
    {
        $owner = $this->getOwner();
        return (bool) ($owner->FacebookURL || $owner->TwitterURL || $owner->InstagramURL || $owner->LinkedInURL);
    }
}
