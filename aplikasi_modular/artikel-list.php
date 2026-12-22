<?php
// artikel-list.php - halaman Praktikum 13 (pagination dan pencarian AJAX).
// Dibuka langsung: /aplikasi_modular/artikel-list.php
// File fisik dilewati oleh aturan .htaccess (RewriteCond !-f), sehingga router index.php
// dan file Praktikum 10-12 tidak perlu diubah. Tampilan memakai template yang sama.
include __DIR__ . "/template/header.php";
require __DIR__ . "/module/artikel/list.php";
include __DIR__ . "/template/footer.php";
