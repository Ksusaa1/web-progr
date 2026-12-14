<?php

session_start();

require_once __DIR__ . '/../app/config/database.php';

require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';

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

function url(string $controller, string $action, ?int $id = null): string
{
    $params = [
        'controller' => $controller,
        'action' => $action
    ];

    if ($id !== null) {
        $params['id'] = $id;
    }

    return 'index.php?' . http_build_query($params);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$controllers = [
    'authors' => new AuthorController($pdo),
    'books' => new BookController($pdo),
    'users' => new UserController($pdo)
];

$actions = [
    'authors' => [
        'index' => 'GET',
        'show' => 'GET',
        'create' => 'GET',
        'store' => 'POST',
        'edit' => 'GET',
        'update' => 'POST',
        'delete' => 'POST'
    ],
    'books' => [
        'index' => 'GET',
        'show' => 'GET'
    ],
    'users' => [
        'index' => 'GET',
        'show' => 'GET'
    ]
];

function showError(int $status, string $message): void
{
    http_response_code($status);
    $title = 'Помилка ' . $status;

    require __DIR__ . '/../app/views/error.php';
}

$controller = $_GET['controller'] ?? 'authors';
$action = $_GET['action'] ?? 'index';

if (
    !is_string($controller) ||
    !is_string($action) ||
    !isset($controllers[$controller]) ||
    !isset($actions[$controller][$action])
) {
    showError(404, 'Контролер або дію не знайдено.');
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== $actions[$controller][$action]) {
    header('Allow: ' . $actions[$controller][$action]);
    showError(405, 'Метод запиту не дозволений.');
    exit;
}

$handler = $controllers[$controller];

if (in_array($action, ['show', 'edit', 'update', 'delete'], true)) {

    $id = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        showError(404, 'Некоректний ID.');
        exit;
    }

    $handler->$action($id);

} else {
    $handler->$action();
}