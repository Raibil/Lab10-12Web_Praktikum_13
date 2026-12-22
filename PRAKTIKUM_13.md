# Praktikum 13 - Tambahan Kode (Pagination dan Pencarian AJAX)

Folder ini adalah salinan project `lab10_php_oop_12` (Praktikum 10-12). Logika kode lama
**tidak diubah**. Perubahan pada file lama hanya dua hal:

1. Nama folder pada path/URL diganti dari `/lab10_php_oop_12/` menjadi `/lab10_php_oop_13/`
   (`.htaccess`, `class/auth.php`, `template/sidebar.php`, `assets/js/artikel-api.js`, dan file
   `module/`). `README.md` bawaan Praktikum 12 dibiarkan apa adanya.
2. Satu route (`artikel/list`) ditambahkan ke `index.php` dan satu link "Cari Artikel"
   ditambahkan ke `template/sidebar.php`.

Praktikum 13 menambahkan 5 file baru:

| File baru                                        | Fungsi                                                         |
|--------------------------------------------------|----------------------------------------------------------------|
| `aplikasi_modular/api/artikel-list.php`          | Endpoint JSON: pagination (10 data/halaman) dan pencarian judul |
| `aplikasi_modular/class/ArtikelPaginator.php`    | Turunan `Database` (tanpa mengubah `Database.php`) berisi query COUNT + LIMIT/OFFSET |
| `aplikasi_modular/assets/js/artikel-list.js`     | Fetch API, debounce 350 ms, render daftar dan tombol halaman   |
| `aplikasi_modular/module/artikel/list.php`       | Markup daftar: kolom cari, status, daftar, navigasi halaman    |
| `aplikasi_modular/artikel-list.php`              | Pintu masuk halaman (memakai template header/sidebar/footer yang sama) |

## Cara membuka

```
http://localhost/lab10_php_oop_13/aplikasi_modular/artikel/list
```

atau klik **Cari Artikel** pada sidebar. Alamat langsung
`.../aplikasi_modular/artikel-list.php` juga tetap berfungsi. Tabel yang dipakai:
`artikel (id, judul, isi)`.

## Endpoint

`GET api/artikel-list.php?q=<kata kunci>&page=<nomor halaman>`

```json
{
  "success": true,
  "data": [ { "id": 3, "judul": "...", "isi": "..." } ],
  "pagination": { "current_page": 1, "per_page": 10, "total": 29, "total_pages": 3 }
}
```

| Status | Kondisi                                                  |
|--------|----------------------------------------------------------|
| 200    | Berhasil (data kosong tetap 200 dengan `"data": []`)     |
| 400    | `q` bukan teks atau lebih dari 100 karakter              |
| 405    | Method selain GET                                        |
| 500    | Kesalahan server (pesan umum, detail masuk `error_log`)  |

Catatan perilaku: `page` yang tidak valid (kosong, huruf, 0, negatif) menjadi halaman 1;
`page` di luar rentang dikembalikan ke halaman terakhir; karakter `%` dan `_` pada kata
kunci dicari sebagai teks biasa.

## Pengujian (AJ-01 s.d. AJ-08)

| ID    | Skenario                  | Hasil yang diharapkan                                  |
|-------|---------------------------|--------------------------------------------------------|
| AJ-01 | Halaman pertama           | Maksimal 10 data dan info halaman benar                |
| AJ-02 | Halaman berikutnya        | Data berubah tanpa reload penuh                        |
| AJ-03 | Halaman sebelumnya        | Kembali ke halaman sebelumnya                          |
| AJ-04 | Pencarian cocok           | Hanya data yang cocok tampil                           |
| AJ-05 | Pencarian tidak cocok     | Pesan "Data tidak ditemukan."                          |
| AJ-06 | Cari saat di halaman akhir| Hasil dimulai dari halaman 1                           |
| AJ-07 | Input kosong              | Seluruh data tampil kembali dengan pagination          |
| AJ-08 | Request gagal             | Pesan gagal tampil dan aplikasi tidak crash            |
