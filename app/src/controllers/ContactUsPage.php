<?php

use Psr\Log\LoggerInterface;
use SilverStripe\Control\Email\Email;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\SiteConfig\SiteConfig;

class ContactUsPageController extends PageController
{
    private static $allowed_actions = ['ContactForm'];

    /**
     * Name of the hidden honeypot field. Humans never see it; bots that fill
     * every input do, and their submissions are silently discarded.
     */
    private const HONEYPOT_FIELD = 'Website';

    public function ContactForm()
    {
        // The input classes are set as an attribute, not with addExtraClass(),
        // which would also put them on each field's holder div.
        $fields = FieldList::create(
            TextField::create('Name', 'Your Name')
                ->setMaxLength(100)
                ->setAttribute('placeholder', 'Your Name*')
                ->setAttribute('class', 'form-control glass-input'),

            EmailField::create('Email', 'Email Address')
                ->setMaxLength(255)
                ->setAttribute('placeholder', 'Email Address*')
                ->setAttribute('class', 'form-control glass-input'),

            TextareaField::create('Message', 'Message')
                ->setAttribute('placeholder', 'Write your message...')
                ->setAttribute('maxlength', 5000)
                ->setRows(4)
                ->setAttribute('class', 'form-control glass-input'),

            TextField::create(self::HONEYPOT_FIELD, 'Leave this field empty')
                ->setAttribute('autocomplete', 'off')
                ->setAttribute('tabindex', '-1')
                // Applied to the field holder too, so the label is hidden as well.
                ->addExtraClass('visually-hidden')
        );

        $actions = FieldList::create(
            FormAction::create('submit', 'Send Message')
                ->addExtraClass('btn btn-gradient w-100 py-3 mt-2')
        );

        $required = RequiredFieldsValidator::create(['Name', 'Email', 'Message']);

        return Form::create($this, 'ContactForm', $fields, $actions, $required)
            ->addExtraClass('contact-form');
    }

    public function submit(array $data, Form $form)
    {
        $successMessage = 'Thank you. We will get back to you shortly.';

        // Bot filled in the honeypot: pretend it worked, store nothing.
        if (!empty($data[self::HONEYPOT_FIELD])) {
            $form->sessionMessage($successMessage, 'good');
            return $this->redirectBack();
        }

        $name = $this->singleLine($data['Name'] ?? '', 100);
        $email = trim((string) ($data['Email'] ?? ''));
        $message = mb_substr(trim((string) ($data['Message'] ?? '')), 0, 5000);

        // Save first, so the message is never lost if email delivery fails.
        $submission = ContactUsSubmission::create([
            'Name'    => $name,
            'Email'   => $email,
            'Message' => $message,
        ]);
        $submission->write();

        try {
            $this->sendNotification($name, $email, $message);
            $submission->EmailSent = true;
            $submission->write();
        } catch (Throwable $e) {
            Injector::inst()->get(LoggerInterface::class)->error(
                'Contact form notification email failed: ' . $e->getMessage(),
                ['exception' => $e, 'submissionID' => $submission->ID]
            );
        }

        $form->sessionMessage($successMessage, 'good');
        return $this->redirectBack();
    }

    private function sendNotification(string $name, string $email, string $message): void
    {
        $esc = fn (string $value) => htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $html = '<h2>New Contact Message</h2>'
            . '<p><strong>Name:</strong> ' . $esc($name) . '</p>'
            . '<p><strong>Email:</strong> ' . $esc($email) . '</p>'
            . '<p><strong>Message:</strong></p>'
            . '<p>' . nl2br($esc($message)) . '</p>';

        $text = "New Contact Message\n\nName: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";

        // From uses the site's configured address (Email.admin_email), never the
        // visitor's: sending "from" their domain fails SPF/DMARC and allows spoofing.
        $mail = Email::create()
            ->setTo($this->getRecipient())
            ->setReplyTo($email, $name)
            ->setSubject('New contact message from ' . $name)
            ->html($html)
            ->text($text);

        $mail->send();
    }

    /**
     * The contact email from Settings → Contact Details, if it is a valid email
     * address, otherwise the site's admin email.
     */
    private function getRecipient(): string|array
    {
        $address = trim((string) SiteConfig::current_site_config()->ContactEmail);
        if (filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return $address;
        }

        return Email::config()->get('admin_email');
    }

    private function singleLine(string $value, int $maxLength): string
    {
        $value = preg_replace('/[\r\n\t]+/', ' ', $value);
        return mb_substr(trim($value), 0, $maxLength);
    }
}
