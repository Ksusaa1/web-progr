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
            width: 600px;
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
            width: 568px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h1>Каталог книг у бібліотеці</h1>
<p>Лабораторна робота №16. Варіант №2</p>

<h2>Список книг</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Назва книги</th>
    </tr>

    <?php foreach ($books as $book): ?>
        <tr>
            <td><?= e($book->id) ?></td>
            <td><?= e($book->title) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Список авторів</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Ім'я автора</th>
    </tr>

    <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= e($author->id) ?></td>
            <td><?= e($author->name) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Картка книги</h2>

<?php if ($selectedBook !== null): ?>
    <div class="card">
        <p>ID: <?= e($selectedBook->id) ?></p>
        <p>Назва: <?= e($selectedBook->title) ?></p>
    </div>
<?php else: ?>
    <p>Книгу не знайдено.</p>
<?php endif; ?>

<h2>Картка автора</h2>

<?php if ($selectedAuthor !== null): ?>
    <div class="card">
        <p>ID: <?= e($selectedAuthor->id) ?></p>
        <p>Ім'я: <?= e($selectedAuthor->name) ?></p>
    </div>
<?php else: ?>
    <p>Автора не знайдено.</p>
<?php endif; ?>

</body>
</html>