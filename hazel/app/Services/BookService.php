<?php

namespace App\Services;

use Illuminate\Http\Request;

class BookService
{
    public function getBooks(Request $request): array
    {
        $books = $request->user()->books()->get();
        $bookId = $books->first()->id ?? 0;

        if ((int) $request->bookId !== 0) {
            $bookId = (int) $request->bookId;
        }

        if ($bookId !== 0) {
            $activeBook = $books->find($bookId);
            $activeBookKey = $books->search($activeBook);
            $books->forget($activeBookKey);
            $books->prepend($activeBook);
        }

        return $books->toArray();
    }
}
