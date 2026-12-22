<?php
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
 
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;
 
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "artikel/list" => __DIR__ . "/module/artikel/list.php"
    
];
 
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "dashboard/profil",
    "admin/kelola"
];
 
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
 if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}
include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
?>
