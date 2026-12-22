<?php
// module/artikel/tambah.php
$db = new Database();
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } elseif ($db->insertArtikel($judul, $isi)) {
        header("Location: /lab10_php_oop_13/aplikasi_modular/artikel/index");
        exit;
    } else {
        $pesan = "Data gagal disimpan.";
    }
}
$form = new Form("", "Simpan");
$form->addField("judul", "Judul");
$form->addField("isi", "Isi", "textarea");
?>
<h2>Tambah Artikel</h2>
<p><?= htmlspecialchars($pesan) ?></p>
<?php $form->displayForm(); ?>
