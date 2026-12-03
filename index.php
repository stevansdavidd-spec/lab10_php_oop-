<?php
session_start();
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($base !== '' && $base !== '/') $path = substr($path, strlen($base));
$segments = array_values(array_filter(explode('/', trim($path, '/'))));
$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

$routes = [
    'artikel/index'  => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah'   => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus'  => __DIR__ . '/module/artikel/hapus.php',
];
$key = $module . '/' . $page;

require __DIR__ . '/template/header.php';
if (isset($routes[$key])) {
    require $routes[$key];
} else {
    http_response_code(404);
    echo '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2><p>Route yang diminta tidak tersedia.</p><a class="btn" href="artikel/index">Kembali</a></section>';
}
require __DIR__ . '/template/footer.php';
