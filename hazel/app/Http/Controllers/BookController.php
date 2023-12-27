<?php

namespace App\Http\Controllers;

use App\Repository\BookRepositoryInterface;
use App\Repository\InventoryRepositoryInterface;
use App\Services\InvoiceService;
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

    public function list(): array
    {
        return $this->bookRepository->allBooksWithUsers();
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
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
}
