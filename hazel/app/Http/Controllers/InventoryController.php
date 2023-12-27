<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryRequest;
use App\Repository\InventoryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class InventoryController extends Controller
{
    protected InventoryRepositoryInterface $inventoryRepository;

    public function __construct(InventoryRepositoryInterface $inventoryRepository)
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response
    {
        $inventory = $this->inventoryRepository->all();

        return Inertia::render('Inventory', [
            'inventory' => $inventory
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InventoryRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        $validatedData['date'] = date('Y-m-d', strtotime($validatedData['date']));

        $bookId = session('bookId');

        $this->inventoryRepository->store([
            'date' => $validatedData['date'],
            'name' => $validatedData['name'],
            'doc_number' => $validatedData['doc_number'],
            'quantity' => $validatedData['quantity'],
            'value' => $validatedData['value'],
            'book' => $bookId,
            'record_number' => $validatedData['record_number'],
            'description' => $validatedData['description'],
            'financial_book' => $validatedData['financial_book'],
        ]);

        return Redirect::route('book.show', ['bookId' => $bookId]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $this->inventoryRepository->update($request);

        return Redirect::route('inventory.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->inventoryRepository->delete($id);
        $bookId = session('bookId');

        return Redirect::route('book.show', ['bookId' => $bookId]);
    }
}
