<?php

namespace App\Repository\Eloquent;

use App\Models\User;
use App\Repository\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * @var \Illuminate\Database\Eloquent\Model
     */
    protected \Illuminate\Database\Eloquent\Model $model;

    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function getAllUsers(): array
    {
        $allUsers = [];
        $users = $this->model->all();

        foreach ($users as $user) {
            $allUsers[] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'active' => $user->active,
            ];
        }

        return $allUsers;
    }

    public function destroy(int $id): void
    {
        $this->model->destroy($id);
    }

    public function activate(int $id): void
    {
        $book = $this->model->where('id', $id);
        $active = (bool) $book->first()->active;

        $this->model->where('id', $id)->update(['active' => !$active]);
    }

    public function assignBook(int $userId, int $bookId): void
    {
        $user = $this->model->where('id', $userId)->first();
        $user->books()->attach($bookId);
    }
}
