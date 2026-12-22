<?php
// module/artikel/index.php (daftar + hapus)
$db = new Database();
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_id"])) {
    Auth::requireLogin();                         // <- tambahkan ini
    $db->deleteArtikel((int)$_POST["hapus_id"]);
}
$rows = $db->getArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop_13/aplikasi_modular/artikel/tambah">Tambah Artikel</a>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Judul</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
  <td><?= (int)$r["id"] ?></td>
  <td><?= htmlspecialchars($r["judul"]) ?></td>
  <td>
    <a href="/lab10_php_oop_13/aplikasi_modular/artikel/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
    <form method="post" style="display:inline"
          onsubmit="return confirm('Hapus artikel ini?')">
      <input type="hidden" name="hapus_id" value="<?= (int)$r["id"] ?>">
      <button type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
