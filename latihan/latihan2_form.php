<?php
require_once __DIR__ . '/../lab10_php_oop/class/Form.php';

$form = new Form("", "Kirim Data Mahasiswa");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "L");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling",
    "Olahraga" => "Olahraga"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Jl. Inspeksi Kalimalang, Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Form Dinamis OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; }
        td { padding: 8px; vertical-align: top; }
        .result { background: #f4f8fb; border: 1px solid #b6d4fe; padding: 16px; margin-top: 20px; max-width: 600px; }
    </style>
</head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="result">
            <h3>Hasil Data POST (Dengan Escaping HTML):</h3>
            <p><strong>Nama:</strong> <?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Password:</strong> <?= str_repeat('*', strlen($_POST['pass'] ?? '')) ?> (Tersimpan aman)</p>
            <p><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($_POST['tanggal_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($_POST['jenis_kelamin'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Agama:</strong> <?= htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Hobi:</strong>
                <?php
                $hobi = $_POST['hobi'] ?? [];
                echo !empty($hobi) ? htmlspecialchars(implode(", ", $hobi), ENT_QUOTES, 'UTF-8') : "-";
                ?>
            </p>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
