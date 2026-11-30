<?php
$db = new Database();
$errors = [];
$old = ['nama' => '', 'email' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old['nama'] = trim($_POST['nama'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');

    if ($old['nama'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Nama wajib diisi dan format email harus valid.";
    }

    if (empty($errors)) {
        try {
            if ($db->insertUser($old['nama'], $old['email'])) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pengguna berhasil ditambahkan.'];
                header("Location: /lab10_php_oop/user/index");
                exit;
            } else {
                $errors[] = "Gagal menyimpan pengguna.";
            }
        } catch (Throwable $e) {
            $errors[] = "Email sudah terdaftar atau terjadi kesalahan database.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], true, $old['nama']);
$form->addField("email", "Email", "text", [], true, $old['email']);
?>
<div class="card">
    <div class="card-header">
        <h2>Tambah Pengguna</h2>
        <a href="/lab10_php_oop/user/index" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>
</div>
