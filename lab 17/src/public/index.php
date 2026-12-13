<?php

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/Author.php';

function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$books = Book::all($pdo);
$authors = Author::all($pdo);

$selectedBook = Book::find($pdo, 1);
$selectedAuthor = Author::find($pdo, 1);

$authorBooks = $selectedAuthor !== null
    ? $selectedAuthor->books()
    : [];

$bookAuthor = $selectedBook !== null
    ? $selectedBook->author()
    : null;

$emptyAuthor = Author::find($pdo, 4);
$bookWithoutAuthor = Book::find($pdo, 5);

require __DIR__ . '/../app/views/v_index.php';