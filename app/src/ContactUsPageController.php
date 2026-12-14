<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\RequiredFields;
use SilverStripe\Control\Email\Email;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;

class ContactUsPageController extends PageController
{
    private static $allowed_actions = ['ContactForm'];

    public function ContactForm()
    {
        $fields = FieldList::create(
            TextField::create('Name', 'Your Name')->addExtraClass('form-control bg-transparent border border-white text-white'),
            EmailField::create('Email', 'Your Email')->addExtraClass('form-control bg-transparent border border-white text-white'),
            TextField::create('Phone', 'Your Phone')->addExtraClass('form-control bg-transparent border border-white text-white'),
            TextField::create('Project', 'Your Project')->addExtraClass('form-control bg-transparent border border-white text-white'),
            TextField::create('Subject', 'Subject')->addExtraClass('form-control bg-transparent border border-white text-white'),
            TextareaField::create('Message', 'Message')->setRows(5)->addExtraClass('form-control bg-transparent border border-white text-white')
        );

        $actions = FieldList::create(
            FormAction::create('submit', 'Send Message')->addExtraClass('btn btn-light text-primary w-100 py-3')
        );

        $required = RequiredFieldsValidator::create(['Name', 'Email', 'Message']);

        return Form::create($this, 'ContactForm', $fields, $actions, $required);
    }

    public function submit($data, $form)
    {
        $email = Email::create();
        $email->setTo('info@integralsecurity.com');
        $email->setFrom($data['Email']);
        $email->setSubject("New Contact Form: {$data['Subject']}");

        $body = "
            <h2>New Contact Message</h2>
            <p><strong>Name:</strong> {$data['Name']}</p>
            <p><strong>Email:</strong> {$data['Email']}</p>
            <p><strong>Phone:</strong> {$data['Phone']}</p>
            <p><strong>Project:</strong> {$data['Project']}</p>
            <p><strong>Subject:</strong> {$data['Subject']}</p>
            <p><strong>Message:</strong></p>
            <p>{$data['Message']}</p>
        ";
        $email->setBody($body);
        $email->send();

        $form->sessionMessage('Thank you. We will get back to you shortly.', 'success');
        return $this->redirectBack();
    }
}