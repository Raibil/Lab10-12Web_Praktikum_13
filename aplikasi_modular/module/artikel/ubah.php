<?php
// module/artikel/ubah.php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);
if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul !== "" && $isi !== "" && $db->updateArtikel($id, $judul, $isi)) {
        header("Location: /lab10_php_oop_13/aplikasi_modular/artikel/index");
        exit;
    }
    $pesan = "Gagal menyimpan perubahan.";
}
$form = new Form("", "Perbarui");
$form->addField("judul", "Judul", "text", [], true, $artikel["judul"]);
$form->addField("isi", "Isi", "textarea", [], true, $artikel["isi"]);
?>
<h2>Ubah Artikel</h2>
<p><?= htmlspecialchars($pesan) ?></p>
<?php $form->displayForm(); ?>
