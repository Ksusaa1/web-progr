<?php

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/Author.php';

header('Content-Type: text/plain; charset=UTF-8');

$pdo->beginTransaction();

try {
    $book = Book::create($pdo, [
        'title' => 'Тестова книга',
        'author_id' => 1
    ]);

    echo "CREATE: " . $book->title . "\n";
    echo "Клас: " . get_class($book) . "\n";

    $id = $book->id;

    $found = Book::find($pdo, $id);
    echo "FIND: " . $found->title . "\n";

    $book->update([
        'title' => 'Оновлена книга'
    ]);

    echo "UPDATE: " . Book::find($pdo, $id)->title . "\n";

    $book->title = 'Збережена книга';
    $book->save();

    echo "SAVE: " . Book::find($pdo, $id)->title . "\n";

    echo "ALL: " . count(Book::all($pdo)) . " книг\n";

    $book->delete();

    echo "DELETE: ";
    echo Book::find($pdo, $id) === null
        ? "успішно\n" : "помилка\n";

    $author = Author::find($pdo, 1);
    echo "Клас автора: " . get_class($author);
echo "\n\nПеревірка Author:\n";

    $newAuthor = new Author($pdo, [
        'name' => 'Тестовий автор'
    ]);

    $newAuthor->save();
    $authorId = $newAuthor->id;

    echo "SAVE (новий): " . $newAuthor->name . "\n";

    $newAuthor->update([
        'name' => 'Оновлений автор'
    ]);

    echo "UPDATE: " . Author::find($pdo, $authorId)->name . "\n";

    echo "ALL: " . count(Author::all($pdo)) . " авторів\n";

    $newAuthor->delete();

    echo "DELETE: ";
    echo Author::find($pdo, $authorId) === null
        ? "успішно\n" : "помилка\n";

} finally {
    $pdo->rollBack();
}