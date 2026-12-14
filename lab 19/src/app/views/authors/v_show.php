<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>

    <nav>
        <a href="<?= e(url('authors', 'index')) ?>">Автори</a>
        <a href="<?= e(url('books', 'index')) ?>">Книги</a>
        <a href="<?= e(url('users', 'index')) ?>">Користувачі</a>
    </nav>

    <h1><?= e($item->name) ?></h1>

    <p>ID: <?= e($item->id) ?></p>

    <h2>Книги автора</h2>

    <?php if (empty($books)): ?>
        <p>У цього автора немає книг.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($books as $book): ?>
                <li>
                    <a href="<?= e(url('books', 'show', $book->id)) ?>">
                        <?= e($book->title) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="<?= e(url('authors', 'edit', $item->id)) ?>">
        Редагувати
    </a>

    <form method="POST"
          action="<?= e(url('authors', 'delete', $item->id)) ?>">

        <input type="hidden" name="csrf_token"
               value="<?= e($_SESSION['csrf_token']) ?>">

        <button type="submit">Видалити автора</button>

    </form>

    <a href="<?= e(url('authors', 'index')) ?>">
        Назад до списку
    </a>

</body>
</html>