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

    <h1><?= e($title) ?></h1>

    <p>ID: <?= e($item->id) ?></p>

    <p>Ім'я користувача: <?= e($item->username) ?></p>

    <p>Email: <?= e($item->email) ?></p>

    <a href="<?= e(url('users', 'index')) ?>">
        Назад до списку користувачів
    </a>

</body>
</html>