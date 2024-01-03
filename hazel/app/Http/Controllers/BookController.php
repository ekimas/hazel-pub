<?php

namespace App\Http\Controllers;

use App\Repository\BookRepositoryInterface;
use App\Repository\InventoryRepositoryInterface;
use App\Services\InvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    private InvoiceService $invoiceService;

    private BookRepositoryInterface $bookRepository;

    private InventoryRepositoryInterface $inventoryRepository;

    public function __construct(InvoiceService $invoiceService, BookRepositoryInterface $bookRepository, InventoryRepositoryInterface $inventoryRepository)
    {
        $this->invoiceService = $invoiceService;
        $this->bookRepository = $bookRepository;
        $this->inventoryRepository = $inventoryRepository;
    }

    public function show(Request $request, int $bookId = 0): \Inertia\Response
    {
        $books = $request->user()->books()->get();

        if ($bookId === 0) {
            $bookId = $books->first()->id;
        }

        session(['bookId' => $bookId]);

        $invoices = $this->invoiceService->getInvoicesInBook($bookId);
        $inventory = $this->inventoryRepository->getInventoryInBook($bookId);

        return Inertia::render('Dashboard', [
            'offlineBook' => $invoices['offlineBook'],
            'onlineBook' => $invoices['onlineBook'],
            'inventory' => $inventory,
        ]);
    }

    public function list(?bool $onlyActive = false): array
    {
        return $this->bookRepository->allBooksWithUsers($onlyActive);
    }

    public function store(Request $request): void
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->bookRepository->store([
            'name' => $request->name,
            'active' => false,
        ]);

        return redirect()->route('book.list');
    }

    public function activate(int $id): void
    {
        $this->bookRepository->activate($id);
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->bookRepository->destroy($id);

        return redirect()->route('book.list');
    }

    /**
     * @throws \Exception
     */
    public function generate(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $request->validate([
            'year' => 'required',
            'checked' => 'required',
        ]);

        switch ((int) $request->checked) {
            // finance
            case 0:
                $invoices = $this->invoiceService->generate($request->year, true);
                $name = 'finance_' . $request->year . '_' . session('bookId');
                break;
            case 1:
                $invoices = $this->invoiceService->generate($request->year, false);
                $name = 'inventory_' . $request->year . '_' . session('bookId');
                break;
//                case 'inventory':
//                    $invoices = $this->inventoryRepository->getInventoryInBook(session('bookId'));
//                    break;
        }

        $pdf = PDF::loadView('pdf.pdf', ['invoices' => $invoices]);
        return $pdf->download($name . '.pdf');
    }

    public function pdf(Request $request): \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
    {
        return view('pdf.pdf', ['invoices' => $this->invoiceService->generate('2023', true)]);
    }
}
