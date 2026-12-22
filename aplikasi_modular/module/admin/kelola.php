<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Kelola Pengguna (Admin)</h2>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>
