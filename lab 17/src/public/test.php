<?php

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/Author.php';

header('Content-Type: text/plain; charset=UTF-8');

$author = Author::find($pdo, 1);

echo "hasMany(): " . count($author->books()) . " книги\n";

foreach ($author->books() as $book) {
    echo $book->title . "\n";
}

$book = Book::find($pdo, 1);

echo "\nbelongsTo(): " . $book->author()->name . "\n";

$emptyAuthor = Author::find($pdo, 4);

echo "Автор без книг: "
    . count($emptyAuthor->books()) . "\n";

$bookWithoutAuthor = Book::find($pdo, 5);

echo "Книга без автора: ";
echo $bookWithoutAuthor->author() === null
    ? "null\n" : "Помилка\n";

$newAuthor = new Author($pdo, [
    'name' => 'Новий автор'
]);

echo "Незбережений автор: "
    . count($newAuthor->books()) . " книг\n";

echo "\nПеревірка CRUD:\n";

$pdo->beginTransaction();

try {
    $author = Author::create($pdo, [
        'name' => 'Тестовий автор'
    ]);

    $book = Book::create($pdo, [
        'title' => 'Тестова книга',
        'author_id' => $author->id
    ]);

    echo "CREATE: " . $book->title . "\n";

    echo "FIND: "
        . Book::find($pdo, $book->id)->title . "\n";

    echo "hasMany: "
        . count($author->books()) . " книга\n";

    echo "belongsTo: "
        . $book->author()->name . "\n";

    $book->update([
        'title' => 'Оновлена книга'
    ]);

    echo "UPDATE: " . $book->title . "\n";

    $book->title = 'Збережена книга';
    $book->save();

    echo "SAVE: "
        . Book::find($pdo, $book->id)->title . "\n";

    echo "ALL: "
        . count(Book::all($pdo)) . " книг\n";

    $author->delete();

    $book = Book::find($pdo, $book->id);

    echo "ON DELETE SET NULL: ";
    echo $book->author() === null
        ? "успішно\n" : "помилка\n";

    $book->delete();

    echo "DELETE: ";
    echo Book::find($pdo, $book->id) === null
        ? "успішно\n" : "помилка\n";

} finally {
    $pdo->rollBack();
}