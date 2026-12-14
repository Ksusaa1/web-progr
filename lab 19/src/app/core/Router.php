<?php

class Router
{
    private array $routes = [];

    public function addRoute(
        string $method,
        string $path,
        callable $handler
    ): void {
        $pattern = preg_quote($path, '~');

        $pattern = str_replace(
            preg_quote('{id}', '~'),
            '([1-9][0-9]*)',
            $pattern
        );

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => '~^' . $pattern . '$~D',
            'handler' => $handler
        ];
    }

    public function handleRequest(
        string $method,
        string $path
    ): void {
        $allowed = [];

        foreach ($this->routes as $route) {
            if (!preg_match(
                $route['pattern'],
                $path,
                $matches
            )) {
                continue;
            }

            $params = [];

            if (isset($matches[1])) {
                $id = filter_var(
                    $matches[1],
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                if ($id === false) {
                    continue;
                }

                $params[] = $id;
            }

            if ($route['method'] !== strtoupper($method)) {
                $allowed[] = $route['method'];
                continue;
            }

            call_user_func_array(
                $route['handler'],
                $params
            );

            return;
        }

        if (!empty($allowed)) {
            header(
                'Allow: ' .
                implode(', ', array_unique($allowed))
            );

            $this->error(
                405,
                'Метод запиту не дозволено'
            );

            return;
        }

        $this->error(404, 'Маршрут не знайдено');
    }

    private function error(
        int $status,
        string $message
    ): void {
        http_response_code($status);
        $title = 'Помилка ' . $status;

        require __DIR__ . '/../views/error.php';
    }
}