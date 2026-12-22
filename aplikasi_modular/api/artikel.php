<?php
// api/artikel.php - REST API artikel (GET, POST, PUT, PATCH, DELETE)
session_start();
require_once __DIR__ . '/../class/Database.php';
 
header('Content-Type: application/json; charset=utf-8');
 
function kirim($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
 
$method = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
 
if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}
 
// Semua method selain GET mengubah data: wajib login (JSON 401, bukan redirect)
if ($method !== 'GET' && !isset($_SESSION['user'])) {
    kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
}
 
// ID dari query string untuk PUT, PATCH, dan DELETE
$id = null;
if (in_array($method, ['PUT', 'PATCH', 'DELETE'], true)) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
}
 
// Body JSON untuk POST, PUT, dan PATCH
$input = [];
if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
}
 
try {
    $db = new Database();
 
    switch ($method) {

case 'GET':
    // Jika ID diberikan, cari artikel berdasarkan ID
    if (isset($_GET['id'])) {
        $idGet = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idGet || $idGet < 1) {
            kirim(400, [
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $artikel = $db->getArticleById($idGet);

        if (!$artikel) {
            kirim(404, [
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
        }

        kirim(200, [
            'success' => true,
            'data' => $artikel
        ]);
    }

    // Jika ID tidak diberikan, tampilkan semua artikel
    kirim(200, [
        'success' => true,
        'data' => $db->getAllArticles()
    ]);
        case 'POST':
            $judul = trim($input['judul'] ?? '');
            $isi = trim($input['isi'] ?? '');
            if ($judul === '' || $isi === '') {
                kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            $newId = $db->createArticle($judul, $isi);
            if ($newId === false) {
                kirim(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
            }
            kirim(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $newId
            ]);
 
        case 'PUT':
        case 'PATCH':
            $lama = $db->getArticleById($id);
            if (!$lama) {
                kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            if ($method === 'PUT') {
                // PUT mengganti seluruh resource: judul dan isi wajib ada
                $judul = trim($input['judul'] ?? '');
                $isi = trim($input['isi'] ?? '');
            } else {
                // PATCH memperbarui sebagian: field yang tidak dikirim tetap
                $judul = array_key_exists('judul', $input) ? trim($input['judul']) : $lama['judul'];
                $isi = array_key_exists('isi', $input) ? trim($input['isi']) : $lama['isi'];
            }
            if ($judul === '' || $isi === '') {
                kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
            if (!$db->updateArticle($id, $judul, $isi)) {
                kirim(500, ['success' => false, 'message' => 'Gagal memperbarui artikel']);
            }
            kirim(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
 
        case 'DELETE':
            $baris = $db->deleteArticleById($id);
            if ($baris === false) {
                kirim(500, ['success' => false, 'message' => 'Gagal menghapus artikel']);
            }
            if ($baris === 0) {
                kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
