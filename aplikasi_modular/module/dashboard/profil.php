<?php
// module/dashboard/profil.php
$user = Auth::user();
?>
<h2>Profil Saya</h2>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Email</td><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Role</td><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>