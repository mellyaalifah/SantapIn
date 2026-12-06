<?php
/** Core: fungsi bantu, Router, dan Controller dasar (digabung jadi satu file). */

/**
 * Fungsi bantu yang dipakai di View.
 */

/** Folder dasar aplikasi, mis. "" (root) atau "/santapin/public" (XAMPP). */
function base_path_url(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($dir, '/');
}

/** URL halaman, mis. url('/login'). */
function url(string $path = '/'): string
{
    // Memakai index.php di alamat supaya jalan tanpa .htaccess / mod_rewrite.
    $path = ltrim($path, '/');
    return base_path_url() . '/index.php' . ($path === '' ? '' : '/' . $path);
}

/** URL berkas statis di folder public, mis. asset('css/style.css'). */
function asset(string $path): string
{
    $path = ltrim($path, '/');

    // Tambahkan nomor versi (waktu file terakhir diubah) supaya browser
    // selalu memuat CSS/JS terbaru, bukan salinan lama dari cache.
    $file    = BASE_PATH . '/public/' . $path;
    $versi   = is_file($file) ? filemtime($file) : 1;

    // rawurlencode per bagian agar nama berkas ber-spasi (mis. "Mie Ayam.jpeg") tetap terbaca.
    $urlPath = implode('/', array_map('rawurlencode', explode('/', $path)));

    return base_path_url() . '/' . $urlPath . '?v=' . $versi;
}

/** Data pengguna yang sedang login (dari session), atau null. */
function pengguna(): ?array
{
    return $_SESSION['pengguna'] ?? null;
}

/** Halaman yang butuh login: bila belum login, arahkan ke halaman Masuk. */
function wajibLogin(): void
{
    if (pengguna() === null) {
        header('Location: ' . url('/login'));
        exit;
    }
}

/** Escape output agar aman dari XSS. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Router sederhana: mencocokkan method + path ke method Controller.
 */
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

        // Buang folder dasar (jika aplikasi berjalan di subfolder).
        $base = base_path_url();
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . trim($path, '/');

        // Buang "/index.php" di depan alamat (mis. /index.php/login -> /login).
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

/**
 * Controller dasar: menyediakan render() untuk memuat View di dalam layout.
 */
class Controller
{
    /**
     * @param string $view  Nama view tanpa .php, relatif ke app/Views (mis. 'home/cover')
     * @param array  $data  Variabel yang dikirim ke view
     */
    public function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/app/Views/' . $view . '.php';
    }
}