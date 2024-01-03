<?php

namespace App\Repository\Eloquent;

use App\Models\Book;
use App\Repository\BookRepositoryInterface;
use JetBrains\PhpStorm\Pure;

class BookRepository extends BaseRepository implements BookRepositoryInterface
{
    /**
     * @var Book
     */
    protected \Illuminate\Database\Eloquent\Model $model;

    #[Pure] public function __construct(Book $model)
    {
        parent::__construct($model);
    }

    public function allBooksWithUsers($onlyActive): array
    {
        $booksWithUsers = [];

        if ($onlyActive) {
            $books = $this->model->where('active', 1)->get();
        } else {
            $books = $this->model->all();
        }

        foreach ($books as $book) {
            $booksWithUsers[] = [
                'id' => $book->id,
                'name' => $book->name,
                'active' => $book->active,
                'users' => $book->users()->get(),
            ];
        }

        return $booksWithUsers;
    }

    public function store(array $attributes): \Illuminate\Database\Eloquent\Model
    {
        return $this->model->create($attributes);
    }

    public function destroy(int $id)
    {
        $this->model->destroy($id);
    }

    public function activate(int $id)
    {
        $book = $this->model->where('id', $id);
        $active = (bool) $book->first()->active;

        $this->model->where('id', $id)->update(['active' => !$active]);
    }
}
