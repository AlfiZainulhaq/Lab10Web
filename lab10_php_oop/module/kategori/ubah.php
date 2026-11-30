<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kategori = $db->getKategoriById($id);

if (!$kategori) {
    echo '<div class="card"><div class="alert alert-error">Data kategori tidak ditemukan.</div><a href="/lab10_php_oop/kategori/index" class="btn btn-secondary">Kembali</a></div>';
    return;
}

$errors = [];
$old = [
    'nama_kategori' => $kategori['nama_kategori'],
    'keterangan' => $kategori['keterangan']
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
    $old['keterangan'] = trim($_POST['keterangan'] ?? '');

    if ($old['nama_kategori'] === '') {
        $errors[] = "Nama kategori wajib diisi.";
    }

    if (empty($errors)) {
        if ($db->updateKategori($id, $old['nama_kategori'], $old['keterangan'])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Kategori berhasil diperbarui.'];
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $errors[] = "Gagal memperbarui kategori.";
        }
    }
}

$form = new Form("", "Update Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $old['nama_kategori']);
$form->addField("keterangan", "Keterangan", "textarea", [], false, $old['keterangan']);
?>
<div class="card">
    <div class="card-header">
        <h2>Ubah Kategori</h2>
        <a href="/lab10_php_oop/kategori/index" class="btn btn-secondary">&larr; Kembali</a>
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
