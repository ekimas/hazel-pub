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

    public function getInvoicesInBook(int $bookId): \Illuminate\Support\Collection
    {
        $invoices = $this->invoiceRepository->getInvoicesInBook($bookId);
        $allInvoices = $invoices->toArray();

        $offlineBook = [
            'incomeInvoices' => [],
            'outcomeInvoices' => []
        ];
        $onlineBook = [
            'incomeInvoices' => [],
            'outcomeInvoices' => []
        ];

        foreach ($allInvoices as $singleInvoice => $invoice) {
            // check if invoice's values are different from 0 and if they are, add them to the array depends on the category
            foreach ($invoice as $key => $value) {
                if ((in_array($key, self::INCOME_CATEGORIES) || in_array($key, self::OUTCOME_CATEGORIES)) && $value !== 0.0) {
                    if (in_array($key, self::INCOME_CATEGORIES)) {
                        if ($invoice['online'] === 0) {
                            $offlineBook['incomeInvoices'][] = $invoice;
                        } else {
                            $onlineBook['incomeInvoices'][] = $invoice;
                        }
                        break;
                    } elseif (in_array($key, self::OUTCOME_CATEGORIES)) {
                        if ($invoice['online'] === 0) {
                            $offlineBook['outcomeInvoices'][] = $invoice;
                        } else {
                            $onlineBook['outcomeInvoices'][] = $invoice;
                        }
                        break;
                    }
                }
            }
        }

        return collect([
            'offlineBook' => [
                'incomeInvoices' => $offlineBook['incomeInvoices'],
                'outcomeInvoices' => $offlineBook['outcomeInvoices'],
            ],
            'onlineBook' => [
                'incomeInvoices' => $onlineBook['incomeInvoices'],
                'outcomeInvoices' => $onlineBook['outcomeInvoices'],
            ]
        ]);
    }

    public function generate(int $year, bool $finance): array
    {
        $bookId = session('bookId');
        $isOnline = $finance === true ? 0 : 1;

        $invoices = $this->invoiceRepository->getInvoicesInBookByYear($bookId, $year, $isOnline);

        foreach ($invoices as $key => $invoice) {
            $invoice['date'] = date('d-m-Y', strtotime($invoice['date']));
        }

        return $invoices->toArray();
    }
}
