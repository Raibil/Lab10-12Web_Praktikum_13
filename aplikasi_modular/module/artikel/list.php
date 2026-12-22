<?php
// module/artikel/list.php - Praktikum 13: daftar artikel dengan pagination dan pencarian AJAX
// URL API dan JavaScript dihitung dari lokasi aplikasi, sehingga tidak bergantung pada nama folder.
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$apiUrl = $base . '/api/artikel-list.php';
$jsUrl = $base . '/assets/js/artikel-list.js';
?>
<section class="container" id="artikel-section"
         data-api-url="<?= htmlspecialchars($apiUrl, ENT_QUOTES, 'UTF-8') ?>">
  <h2>Daftar Artikel</h2>

  <label for="keyword">Cari artikel</label>
  <input
    type="search"
    id="keyword"
    placeholder="Ketik judul artikel..."
    autocomplete="off"
  >

  <p id="status" aria-live="polite"></p>
  <div id="article-list"></div>
  <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>

<script src="<?= htmlspecialchars($jsUrl, ENT_QUOTES, 'UTF-8') ?>" defer></script>
