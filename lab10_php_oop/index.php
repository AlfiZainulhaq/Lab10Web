<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route untuk keamanan mencegah LFI (Local File Inclusion)
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "user/index"      => __DIR__ . "/module/user/index.php",
    "user/tambah"     => __DIR__ . "/module/user/tambah.php",
];

$routeKey = $module . "/" . $page;

// Buffer output modul agar header()/redirect tetap berjalan mulus sebelum HTML dicetak
ob_start();
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="card">';
    echo '<h2>404 - Modul atau Halaman Tidak Ditemukan</h2>';
    echo '<p>Route <code>' . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . '</code> tidak terdaftar pada sistem.</p>';
    echo '<br><a href="/lab10_php_oop/artikel/index" class="btn btn-primary">Kembali ke Beranda</a>';
    echo '</div>';
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
?>
