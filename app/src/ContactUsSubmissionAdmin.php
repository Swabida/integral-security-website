
<?php

use SilverStripe\Admin\ModelAdmin;

class ContactUsSubmissionAdmin extends ModelAdmin
{
    private static $managed_models = [
        ContactUsSubmission::class,
    ];

    private static $url_segment = 'contact-submissions';

    private static $menu_title = 'Contact Messages';

    private static $menu_icon_class = 'font-icon-comment';
}