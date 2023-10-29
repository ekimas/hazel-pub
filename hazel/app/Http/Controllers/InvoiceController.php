<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Repository\InvoiceRepositoryInterface;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    /**
     * @var InvoiceRepositoryInterface $invoiceRepository
     */
    protected InvoiceRepositoryInterface $invoiceRepository;

    protected InvoiceService $invoiceService;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository, InvoiceService $invoiceService)
    {
        $this->invoiceRepository = $invoiceRepository;
        $this->invoiceService = $invoiceService;
    }

    public function showOffline(): \Inertia\Response
    {
        $invoices = $this->invoiceService->getAllInvoices(false);

        return Inertia::render('Dashboard', [
            'invoices' => $invoices,
            'online' => 'false'
        ]);
    }

    public function showOnline(): \Inertia\Response
    {
        $invoices = $this->invoiceService->getAllInvoices(true);

        return Inertia::render('Dashboard', [
            'invoices' => $invoices,
            'online' => 'true'
        ]);
    }

    public function store(InvoiceRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validatedData = $request->validated();

        $this->invoiceRepository->store([
            'book_id' => 1,
            'date' => today(),
            'description' => $validatedData['description'],
            'number' => $validatedData['number'],
            'due' => $validatedData['due'] ?? 0.0,
            'service_percentage' => $validatedData['service_percentage'] ?? 0.0,
            'atm' => $validatedData['atm'] ?? 0.0,
            'grant_ko' => $validatedData['grant_ko'] ?? 0.0,
            'grant' => $validatedData['grant'] ?? 0.0,
            'donation' => $validatedData['donation'] ?? 0.0,
            'own_money' => $validatedData['own_money'] ?? 0.0,
            'carry_over' => $validatedData['carry_over'] ?? 0.0,
            'equipment' => $validatedData['equipment'] ?? 0.0,
            'material' => $validatedData['material'] ?? 0.0,
            'maintenance' => $validatedData['maintenance'] ?? 0.0,
            'service' => $validatedData['service'] ?? 0.0,
            'transport' => $validatedData['transport'] ?? 0.0,
            'delegation' => $validatedData['delegation'] ?? 0.0,
            'accommodation' => $validatedData['accommodation'] ?? 0.0,
            'salary' => $validatedData['salary'] ?? 0.0,
            'online' => $validatedData['online'],
            'income' => $validatedData['income'],
        ]);

        return $this->redirectToBook($validatedData['online']);
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $invoice = $this->invoiceRepository->find($id);

        $this->invoiceRepository->delete($id);

        return $this->redirectToBook((bool) $invoice['online']);
    }

    public function update(InvoiceRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validatedData = $request->validated();
        $validatedData['id'] = $request->id;

        $this->invoiceRepository->update($validatedData);

        return $this->redirectToBook($validatedData['online']);
    }

    private function redirectToBook(bool $online): \Illuminate\Http\RedirectResponse
    {
        if ($online) {
            return Redirect::route('bank');
        }

        return Redirect::route('finances');
    }
}
