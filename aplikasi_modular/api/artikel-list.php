<?php
// api/artikel-list.php - Praktikum 13: pagination dan pencarian artikel (JSON)
// Parameter: q (kata kunci, opsional), page (nomor halaman, default 1)

// Jangan tampilkan warning/notice PHP ke output agar JSON tidak rusak.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/../class/ArtikelPaginator.php';

header('Content-Type: application/json; charset=utf-8');

function kirim($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

// Validasi parameter dari browser (jangan dipercaya begitu saja).
$q = $_GET['q'] ?? '';
if (!is_string($q)) {
    kirim(400, ['success' => false, 'message' => 'Parameter q tidak valid']);
}
$keyword = trim($q);
$panjang = function_exists('mb_strlen') ? mb_strlen($keyword, 'UTF-8') : strlen($keyword);
if ($panjang > 100) {
    kirim(400, ['success' => false, 'message' => 'Kata kunci maksimal 100 karakter']);
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;
$perPage = 10;

try {
    $db = new ArtikelPaginator();
    $hasil = $db->paginate($keyword, $page, $perPage);

    kirim(200, [
        'success' => true,
        'data' => $hasil['items'],
        'pagination' => [
            'current_page' => $hasil['page'],
            'per_page'     => $hasil['per_page'],
            'total'        => $hasil['total'],
            'total_pages'  => $hasil['total_pages']
        ]
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
