<?php

namespace App\Repository;

interface UserRepositoryInterface
{
    public function getAllUsers(): array;

    public function destroy(int $id);

    public function activate(int $id);

    public function assignBook(int $userId, int $bookId);
}
