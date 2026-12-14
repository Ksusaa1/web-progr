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

    <p>
        <a href="<?= e(url('authors', 'create')) ?>">
            Додати автора
        </a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Ім'я автора</th>
            <th>Дії</th>
        </tr>

        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item->id) ?></td>
                <td><?= e($item->name) ?></td>
                <td>
                    <a href="<?= e(url('authors', 'show', $item->id)) ?>">
                        Переглянути
                    </a>

                    <a href="<?= e(url('authors', 'edit', $item->id)) ?>">
                        Редагувати
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>