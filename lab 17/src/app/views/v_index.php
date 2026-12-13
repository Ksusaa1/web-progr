<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Каталог книг у бібліотеці</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 40px;
        }

        h1, h2 {
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 700px;
            background: white;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #345b85;
            color: white;
        }

        .card {
            background: white;
            border: 1px solid #aaa;
            padding: 15px;
            width: 668px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h1>Каталог книг у бібліотеці</h1>
<p>Лабораторна робота №17. Варіант №2</p>

<h2>Список книг та їх авторів</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Назва книги</th>
        <th>Автор</th>
    </tr>

    <?php foreach ($books as $book): ?>
        <tr>
            <td><?= e($book->id) ?></td>
            <td><?= e($book->title) ?></td>
            <td>
                <?= e($book->author()?->name ?? 'Без автора') ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Список авторів та їх книг</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Автор</th>
        <th>Книги</th>
    </tr>

    <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= e($author->id) ?></td>
            <td><?= e($author->name) ?></td>
            <td>
                <?php $items = $author->books(); ?>

                <?php if (empty($items)): ?>
                    Книги відсутні
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <div><?= e($item->title) ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Перевірка hasMany()</h2>

<div class="card">
    <p>Автор: <?= e($selectedAuthor?->name) ?></p>

    <p>Книги автора:</p>

    <ul>
        <?php foreach ($authorBooks as $book): ?>
            <li><?= e($book->title) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<h2>Перевірка belongsTo()</h2>

<div class="card">
    <p>Книга: <?= e($selectedBook?->title) ?></p>
    <p>Автор: <?= e($bookAuthor?->name ?? 'Без автора') ?></p>
</div>

<h2>Перевірка автора без книг</h2>

<div class="card">
    <p>Автор: <?= e($emptyAuthor?->name) ?></p>
    <p>Кількість книг:
        <?= count($emptyAuthor?->books() ?? []) ?>
    </p>
</div>

<h2>Перевірка книги без автора</h2>

<div class="card">
    <p>Книга: <?= e($bookWithoutAuthor?->title) ?></p>
    <p>Автор:
        <?= e($bookWithoutAuthor?->author()?->name ?? 'Без автора') ?>
    </p>
</div>

</body>
</html>