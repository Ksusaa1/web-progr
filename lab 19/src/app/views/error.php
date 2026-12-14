<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>

    <h1><?= e($title) ?></h1>

    <p><?= e($message) ?></p>

    <a href="<?= e(url('authors', 'index')) ?>">
        На головну
    </a>

</body>
</html>