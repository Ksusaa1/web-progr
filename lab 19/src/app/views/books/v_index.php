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

    <table>
        <tr>
            <th>ID</th>
            <th>Назва книги</th>
            <th>Дії</th>
        </tr>

        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item->id) ?></td>
                <td><?= e($item->title) ?></td>
                <td>
                    <a href="<?= e(url('books', 'show', $item->id)) ?>">
                        Переглянути
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>