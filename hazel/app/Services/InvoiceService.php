<?php

namespace App\Services;

use App\Repository\InvoiceRepositoryInterface;

class InvoiceService
{
    private const INCOME_CATEGORIES = [
        'due',
        'service_percentage',
        'atm',
        'grant_ko',
        'grant',
        'donation',
        'own_money',
        'carry_over'
    ];

    private const OUTCOME_CATEGORIES = [
        'equipment',
        'material',
        'maintenance',
        'service',
        'transport',
        'delegation',
        'accommodation',
        'salary'
    ];

    /**
     * @var InvoiceRepositoryInterface $invoiceRepository
     */
    protected InvoiceRepositoryInterface $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->invoiceRepository = $invoiceRepository;
    }

    public function getAllInvoices(bool $online): \Illuminate\Support\Collection
    {
        /*
         * @TODO: refactor this method
         */
        $invoices = $this->invoiceRepository->all($online);
        $allInvoices = $invoices->toArray();

        $incomeInvoices = [];
        $outcomeInvoices = [];

        foreach ($allInvoices as $singleInvoice => $invoice) {
            // check if invoice's values are different from 0 and if they are, add them to the array depends on the category
            foreach ($invoice as $key => $value) {
                if ((in_array($key, self::INCOME_CATEGORIES) || in_array($key, self::OUTCOME_CATEGORIES)) && $value !== 0.0) {
                    if (in_array($key, self::INCOME_CATEGORIES)) {
                        $incomeInvoices[] = $invoice;
                        break;
                    } elseif (in_array($key, self::OUTCOME_CATEGORIES)) {
                        $outcomeInvoices[] = $invoice;
                        break;
                    }
                }
            }
        }

        return collect([
            'incomeInvoices' => $incomeInvoices,
            'outcomeInvoices' => $outcomeInvoices,
        ]);
    }
}
