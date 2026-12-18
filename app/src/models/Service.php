<?php

use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;

/**
 * A service card, edited on the Services page. The first 6 are also shown on the Home page.
 */
class Service extends DataObject
{
    private static $table_name = 'Service';

    private static $db = [
        'Title'       => 'Varchar(255)',
        'Description' => 'Text',
        'IconSVG'     => 'Text',
        'SortOrder'   => 'Int',
    ];

    private static $has_one = [
        'ServicesPage'      => ServicesPage::class,
        // The page "Read More" links to.
        'ServiceDetailPage' => ServiceDetailPage::class,
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title'                   => 'Title',
        'ServiceDetailPage.Title' => 'Links To',
        'SortOrder'               => 'Order',
    ];

    public function getCMSFields(): FieldList
    {
        return FieldList::create(
            TextareaField::create('IconSVG', 'Icon SVG')
                ->setRows(5)
                ->setDescription('Paste the full <svg>...</svg> code'),
            TextField::create('Title', 'Title'),
            TextareaField::create('Description', 'Description')->setRows(3),
            DropdownField::create(
                'ServiceDetailPageID',
                'Read More Links To',
                ServiceDetailPage::get()->map('ID', 'Title')
            )
                ->setEmptyString('(the Services page)')
                ->setDescription('The service page the "Read More" button opens.'),
            NumericField::create('SortOrder', 'Sort Order')
                ->setDescription('Lower numbers appear first')
        );
    }

    /**
     * Where the card's "Read More" button goes.
     */
    public function getReadMoreLink(): string
    {
        $detail = $this->ServiceDetailPage();
        if ($detail && $detail->exists()) {
            return $detail->Link();
        }

        $servicesPage = $this->ServicesPage();
        return ($servicesPage && $servicesPage->exists()) ? $servicesPage->Link() : '';
    }
}
