<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\RequiredFields;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\Control\Email\Email;

class ContactUsPageController extends PageController
{
    private static $allowed_actions = ['ContactForm'];

    public function ContactForm()
    {
        $fields = FieldList::create(
            TextField::create('Name', 'Your Name')
                ->setAttribute('placeholder', 'Your Name*')
                ->addExtraClass('form-control glass-input'),

            EmailField::create('Email', 'Email Address')
                ->setAttribute('placeholder', 'Email Address*')
                ->addExtraClass('form-control glass-input'),

            TextareaField::create('Message', 'Message')
                ->setAttribute('placeholder', 'Write your message...')
                ->setRows(4)
                ->addExtraClass('form-control glass-input')
        );

        $actions = FieldList::create(
            FormAction::create('submit', 'Send Message')
                ->addExtraClass('btn btn-gradient w-100 py-3 mt-2')
        );

        $required = RequiredFieldsValidator::create(['Name', 'Email', 'Message']);

        return Form::create($this, 'ContactForm', $fields, $actions, $required)
            ->addExtraClass('contact-form');
    }

    public function submit($data, $form)
    {
        $email = Email::create();
        $email->setTo('info@integralsecurity.com');
        $email->setFrom($data['Email']);
        $email->setSubject("New Contact Message from {$data['Name']}");

        $body = "
            <h2>New Contact Message</h2>
            <p><strong>Name:</strong> {$data['Name']}</p>
            <p><strong>Email:</strong> {$data['Email']}</p>
            <p><strong>Message:</strong></p>
            <p>{$data['Message']}</p>
        ";
        $email->setBody($body);
        $email->send();

        $form->sessionMessage('Thank you. We will get back to you shortly.', 'success');
        return $this->redirectBack();
    }
}