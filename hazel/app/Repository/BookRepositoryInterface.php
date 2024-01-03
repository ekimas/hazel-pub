<?php

namespace App\Repository;

use Illuminate\Database\Eloquent\Model;

interface BookRepositoryInterface
{
    public function allBooksWithUsers($onlyActive): array;

    public function store(array $attributes): Model;

    public function destroy(int $id);

    public function activate(int $id);
}
