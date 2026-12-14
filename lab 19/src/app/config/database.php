<?php

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'lab19');
define('DB_USER', 'root');
define('DB_PASSWORD', '');

$pdo = new PDO(
    'mysql:host=' . DB_HOST .
    ';port=' . DB_PORT .
    ';dbname=' . DB_NAME .
    ';charset=utf8mb4',
    DB_USER,
    DB_PASSWORD,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);