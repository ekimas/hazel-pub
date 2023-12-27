<?php

namespace App\Repository;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface InventoryRepositoryInterface
{
    public function all(): Collection;

    public function store(array $attributes): Model;

    public function delete(int $id);

    public function update($request);

    public function find(int $id): Model;

    public function getInventoryInBook($bookId);
}
