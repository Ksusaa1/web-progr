<?php

session_start();

require_once __DIR__ . '/../app/config/database.php';

require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';

require_once __DIR__ . '/../app/models/Author.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/User.php';

require_once __DIR__ . '/../app/controllers/AuthorController.php';
require_once __DIR__ . '/../app/controllers/BookController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';

function e($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function url(
    string $controller,
    string $action = 'index',
    ?int $id = null
): string {
    $path = '/' . $controller;

    switch ($action) {
        case 'create':
            $path .= '/create';
            break;

        case 'show':
            $path .= '/' . $id;
            break;

        case 'edit':
            $path .= '/' . $id . '/edit';
            break;

        case 'update':
            $path .= '/' . $id . '/update';
            break;

        case 'delete':
            $path .= '/' . $id . '/delete';
            break;

        case 'index':
        case 'store':
            break;
    }

    return '/index.php?' . http_build_query([
        'route' => $path
    ]);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$authors = new AuthorController($pdo);
$books = new BookController($pdo);
$users = new UserController($pdo);

$router = new Router();

// Маршрути авторів
$router->addRoute('GET', '/', [$authors, 'index']);
$router->addRoute('GET', '/authors', [$authors, 'index']);
$router->addRoute('GET', '/authors/create', [$authors, 'create']);
$router->addRoute('GET', '/authors/{id}', [$authors, 'show']);
$router->addRoute('GET', '/authors/{id}/edit', [$authors, 'edit']);

$router->addRoute('POST', '/authors', [$authors, 'store']);
$router->addRoute('POST', '/authors/{id}/update', [$authors, 'update']);
$router->addRoute('POST', '/authors/{id}/delete', [$authors, 'delete']);

// Маршрути книг
$router->addRoute('GET', '/books', [$books, 'index']);
$router->addRoute('GET', '/books/{id}', [$books, 'show']);

// Маршрути користувачів
$router->addRoute('GET', '/users', [$users, 'index']);
$router->addRoute('GET', '/users/{id}', [$users, 'show']);

// Обробка запиту
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = $_GET['route'] ?? '/';

$router->handleRequest(
    $method,
    is_string($path) ? $path : ''
);