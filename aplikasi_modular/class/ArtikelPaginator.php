<?php
// class/ArtikelPaginator.php - Praktikum 13
// Turunan class Database (tidak mengubah Database.php). Properti $conn bersifat
// protected, sehingga hanya dapat diakses dari class turunan seperti ini.
require_once __DIR__ . '/Database.php';

class ArtikelPaginator extends Database
{
    /**
     * Mengambil satu halaman artikel dengan pencarian pada kolom judul.
     * Semua nilai (keyword, LIMIT, OFFSET) dikirim lewat prepared statement.
     *
     * @return array{items: array, total: int, page: int, per_page: int, total_pages: int}
     */
    public function paginate($keyword, $page, $perPage)
    {
        // Karakter khusus LIKE (% dan _) diperlakukan sebagai teks biasa.
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword);
        $like = '%' . $escaped . '%';

        // Hitung seluruh data yang cocok untuk menentukan jumlah halaman.
        $countStmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total
             FROM artikel
             WHERE judul LIKE ? ESCAPE '!'"
        );
        $countStmt->bind_param("s", $like);
        $countStmt->execute();
        $total = (int) $countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();

        $totalPages = (int) ceil($total / $perPage);

        // Halaman di luar rentang dikembalikan ke halaman terakhir yang tersedia.
        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        // Ambil data untuk halaman yang diminta.
        $dataStmt = $this->conn->prepare(
            "SELECT id, judul, isi
             FROM artikel
             WHERE judul LIKE ? ESCAPE '!'
             ORDER BY id DESC
             LIMIT ? OFFSET ?"
        );
        $dataStmt->bind_param("sii", $like, $perPage, $offset);
        $dataStmt->execute();
        $result = $dataStmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $dataStmt->close();

        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages
        ];
    }
}
