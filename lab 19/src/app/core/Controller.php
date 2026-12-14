<?php

class Controller
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function error(int $status, string $message): void
    {
        http_response_code($status);

        $this->render('error', [
            'title' => 'Помилка ' . $status,
            'message' => $message
        ]);
    }

    protected function checkCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            $this->error(403, 'Некоректний CSRF-токен.');
            return false;
        }

        return true;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}