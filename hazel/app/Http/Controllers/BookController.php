<?php

namespace App\Http\Controllers;

use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    private InvoiceService $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function show(Request $request, int $bookId = 0)
    {
        $books = $request->user()->books()->get();

        if ($bookId === 0) {
            $bookId = $books->first()->id;
        }

        $invoices = $this->invoiceService->getInvoicesInBook($bookId);

        return Inertia::render('Dashboard2', [
            'offlineBook' => $invoices['offlineBook'],
            'onlineBook' => $invoices['onlineBook'],
        ]);
    }
}
