<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoicePostRequest;
use App\Repository\InvoiceRepositoryInterface;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    /**
     * @var InvoiceRepositoryInterface $invoiceRepository
     */
    protected InvoiceRepositoryInterface $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->invoiceRepository = $invoiceRepository;
    }

    public function show(): \Inertia\Response
    {
        $invoices = $this->invoiceRepository->all();

        return Inertia::render('Dashboard', [
            'invoices' => $invoices
        ]);
    }

    public function store(InvoicePostRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validatedData = $request->validated();

        $this->invoiceRepository->store([
            'book_id' => 1,
            'date' => today(),
            'description' => $validatedData['description'],
            'number' => $validatedData['number'],
            'due' => $validatedData['due'],
            'service_percentage' => $validatedData['service_percentage'],
            'atm' => $validatedData['atm'],
            'grant_ko' => $validatedData['grant_ko'],
            'grant' => $validatedData['grant'],
            'donation' => $validatedData['donation'],
            'own_money' => $validatedData['own_money'],
            'carry_over' => $validatedData['carry_over'],
            'equipment' => $validatedData['equipment'],
            'material' => $validatedData['material'],
            'maintenance' => $validatedData['maintenance'],
            'service' => $validatedData['service'],
            'transport' => $validatedData['transport'],
            'delegation' => $validatedData['delegation'],
            'accommodation' => $validatedData['accommodation'],
            'salary' => $validatedData['salary'],
            'online' => true,
        ]);

        return to_route('dashboard');
    }

    public function destroy(int $id): void
    {
        $this->invoiceRepository->delete($id);

        $this->show();
    }
}
