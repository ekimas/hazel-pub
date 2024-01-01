<?php

namespace App\Repository\Eloquent;

use App\Models\Inventory;
use App\Repository\InventoryRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\Pure;

class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
    /**
     * @var Inventory
     */
    protected Model $model;

    #[Pure] public function __construct(Inventory $model)
    {
        parent::__construct($model);
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function delete(int $id)
    {
        $this->model->destroy($id);
    }

    public function update($request)
    {
        $inventory = $this->model->find($request['id']);
        $inventory->update($request);
    }

    public function find(int $id): Model
    {
        // TODO: Implement find() method.
    }

    public function getInventoryInBook($bookId)
    {
        return $this->model->where('book', $bookId)->get();
    }
}
