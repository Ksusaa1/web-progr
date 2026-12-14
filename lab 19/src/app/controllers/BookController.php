<?php

class BookController extends Controller
{
    public function index(): void
    {
        $this->render('books/v_index', [
            'title' => 'Список книг',
            'items' => Book::all($this->pdo)
        ]);
    }

    public function show(int $id): void
    {
        $item = Book::find($this->pdo, $id);

        if ($item === null) {
            $this->error(404, 'Книгу не знайдено.');
            return;
        }

        $this->render('books/v_show', [
            'title' => $item->title,
            'item' => $item,
            'author' => $item->author()
        ]);
    }
}