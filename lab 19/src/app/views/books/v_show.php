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

    <h1><?= e($item->title) ?></h1>

    <p>ID: <?= e($item->id) ?></p>

    <h2>Автор книги</h2>

    <?php if ($author !== null): ?>
        <p>
            <a href="<?= e(url('authors', 'show', $author->id)) ?>">
                <?= e($author->name) ?>
            </a>
        </p>
    <?php else: ?>
        <p>Автор не вказаний.</p>
    <?php endif; ?>

    <a href="<?= e(url('books', 'index')) ?>">
        Назад до списку книг
    </a>

</body>
</html>