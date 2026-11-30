<?php
require_once __DIR__ . '/../lab10_php_oop/class/Form.php';
require_once __DIR__ . '/../lab10_php_oop/class/Database.php';

$pesan = "";
$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan format email harus valid.";
    } else {
        try {
            $pesan = $db->insertUser($nama, $email)
                ? "Data user berhasil disimpan."
                : "Data user gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data (Email mungkin sudah terdaftar).";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$users = $db->getAllUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Integrasi Form & Database (OOP)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; margin-top: 12px; }
        td, th { padding: 8px 12px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h2>Form Input User (OOP)</h2>
    <?php if ($pesan !== ""): ?>
        <p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
    <?php endif; ?>
    <?php $form->displayForm(); ?>

    <h3>Daftar User Tersimpan</h3>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
