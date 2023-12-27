<?php

namespace App\Repository\Eloquent;

use App\Models\Invoice;
use App\Repository\InvoiceRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use JetBrains\PhpStorm\Pure;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    /**
     * @var Invoice
     */
    protected Model $model;

    #[Pure] public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function all(bool $online): \Illuminate\Support\Collection
    {
        return $this->model->all()->where('online', $online);
    }

    public function store(array $attributes): \Illuminate\Database\Eloquent\Model
    {
        return $this->model->create($attributes);
    }

    public function delete(int $id)
    {
        $this->model->destroy($id);
    }

    public function update($request)
    {
        $invoice = $this->model->find($request['id']);
        $invoice->update($request);
    }

    public function find(int $id): \Illuminate\Database\Eloquent\Model
    {
        return $this->model->find($id);
    }

    public function getInvoicesInBook($bookId)
    {
        return $this->model->where('book_id', $bookId)->get();
    }

    public function getInvoicesInBookByYear($bookId, $year, $isOnline)
    {
        return $this->model
            ->where('book_id', $bookId)
            ->where('online', $isOnline)
            ->whereYear('date', $year)
            ->orderBy('date', 'asc')->get();
    }
}
