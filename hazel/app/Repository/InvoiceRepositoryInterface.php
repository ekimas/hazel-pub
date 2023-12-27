<?php

namespace App\Repository;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface InvoiceRepositoryInterface
{
    public function all(bool $online): Collection;

    public function store(array $attributes): Model;

    public function delete(int $id);

    public function update($request);

    public function find(int $id): Model;

    public function getInvoicesInBook($bookId);

    public function getInvoicesInBookByYear($bookId, $year, $isOnline);
}
