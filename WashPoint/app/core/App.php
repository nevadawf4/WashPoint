<?php
// Router: /controller/method/param1/param2
class App
{
    public function __construct()
    {
        $url  = $this->parseUrl();
        $name = ucfirst($url[0] ?? 'home') . 'Controller';
        $method = $url[1] ?? 'index';
        $file = __DIR__ . "/../controllers/$name.php";

        if (!preg_match('/^\w+$/', $name) || !file_exists($file)) return $this->notFound();
        require_once $file;
        $controller = new $name;
        if (strpos($method, '__') === 0 || !is_callable([$controller, $method])) return $this->notFound();
        call_user_func_array([$controller, $method], array_slice($url, 2));
    }

    // Apache: .htaccess mengisi ?url= (kosong/tidak ada = halaman Home).
    // PHP built-in server (php -S) tidak memakai .htaccess, jadi khusus di sana path diambil dari REQUEST_URI.
    private function parseUrl()
    {
        if (isset($_GET['url']) && is_string($_GET['url'])) {
            $path = $_GET['url'];
        } elseif (PHP_SAPI === 'cli-server') {
            $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            if (BASEURL !== '' && strpos($path, BASEURL) === 0) {
                $path = substr($path, strlen(BASEURL));
            }
            $path = preg_replace('#^/?index\.php(/|$)#', '', $path);
        } else {
            $path = '';
        }
        $path = trim($path, '/');
        return $path === '' ? [] : explode('/', $path);
    }

    private function notFound()
    {
        http_response_code(404);
        echo '404 - Halaman tidak ditemukan';
    }
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
