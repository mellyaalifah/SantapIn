<?php
function base_path_url(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($dir, '/');
}
function url(string $path = '/'): string
{
    $path = ltrim($path, '/');
    return base_path_url() . '/index.php' . ($path === '' ? '' : '/' . $path);
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file    = BASE_PATH . '/public/' . $path;
    $versi   = is_file($file) ? filemtime($file) : 1;

    return base_path_url() . '/' . $path . '?v=' . $versi;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        $base = base_path_url();
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . trim($path, '/');

        if (str_starts_with($path, '/index.php')) {
            $path = substr($path, strlen('/index.php'));
            $path = '/' . trim($path, '/');
        }

        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo "404 - Halaman belum tersedia";
            return;
        }

        [$class, $action] = $handler;
        (new $class())->$action();
    }
}

class Controller
{
    public function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/app/Views/' . $view . '.php';
    }
}