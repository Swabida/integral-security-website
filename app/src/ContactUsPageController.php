<?php

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\Control\Email\Email;

class ContactUsPageController extends PageController
{
    private static $allowed_actions = ['ContactForm'];

    public function ContactForm()
    {
        $fields = FieldList::create(
            TextField::create('FirstName', 'First name')
                ->setAttribute('placeholder', 'First name')
                ->addExtraClass('form-control rounded-0 py-3'),

            TextField::create('LastName', 'Last name')
                ->setAttribute('placeholder', 'Last name')
                ->addExtraClass('form-control rounded-0 py-3'),

            EmailField::create('Email', 'Email')
                ->setAttribute('placeholder', 'email@example.com')
                ->addExtraClass('form-control rounded-0 py-3'),

            TextField::create('Phone', 'Phone number')
                ->setAttribute('placeholder', '+1 (555) 000-0000')
                ->addExtraClass('form-control rounded-0 py-3'),

            TextareaField::create('Message', 'Message')
                ->setAttribute('placeholder', 'Your message')
                ->setRows(5)
                ->addExtraClass('form-control rounded-0 py-3')
        );

        $actions = FieldList::create(
            FormAction::create('submit', 'Send message')
                ->addExtraClass('btn btn-danger rounded-0 px-4 py-3 mt-2')
        );

        $required = RequiredFieldsValidator::create(['FirstName', 'Email', 'Message']);

        return Form::create($this, 'ContactForm', $fields, $actions, $required);
    }

    public function submit($data, $form)
    {
        $email = Email::create();
        $email->setTo('info@integralsecurity.com');
        $email->setFrom($data['Email']);
        $email->setSubject("New Contact Message from {$data['FirstName']} {$data['LastName']}");

        $body = "
            <h2>New Contact Message</h2>
            <p><strong>Name:</strong> {$data['FirstName']} {$data['LastName']}</p>
            <p><strong>Email:</strong> {$data['Email']}</p>
            <p><strong>Phone:</strong> {$data['Phone']}</p>
            <p><strong>Message:</strong></p>
            <p>{$data['Message']}</p>
        ";
        $email->setBody($body);
        $email->send();

        $form->sessionMessage('Thank you. We will get back to you shortly.', 'success');
        return $this->redirectBack();
    }
}