<?php

namespace App\Services;

use Illuminate\Http\Request;

class BookService
{
    public function getBooks(Request $request): array
    {
        $books = $request->user()->books()->get();

        $bookId = (int) $request->bookId ?? 0;

        if ($bookId !== 0) {
            $activeBook = $books->find($bookId);
            $activeBookKey = $books->search($activeBook);
            $books->forget($activeBookKey);
            $books->prepend($activeBook);
        }

        return $books->toArray();
    }
}
