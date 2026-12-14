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

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST"
          action="<?= e(url('authors', 'store')) ?>">

        <input type="hidden" name="csrf_token"
               value="<?= e($_SESSION['csrf_token']) ?>">

        <label for="name">Ім'я автора:</label>

        <input type="text" id="name" name="name"
               value="<?= e($name) ?>"
               required maxlength="80">

        <button type="submit">Зберегти</button>

    </form>

    <a href="<?= e(url('authors', 'index')) ?>">
        Назад до списку
    </a>

</body>
</html>