<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo '<div class="card"><div class="alert alert-error">Data artikel tidak ditemukan.</div><a href="/lab10_php_oop/artikel/index" class="btn btn-secondary">Kembali</a></div>';
    return;
}

$kategoriList = $db->getAllKategori();
$kategoriOptions = ["" => "-- Pilih Kategori --"];
foreach ($kategoriList as $kat) {
    $kategoriOptions[$kat['id']] = $kat['nama_kategori'];
}

$errors = [];
$old = [
    'judul' => $artikel['judul'],
    'kategori_id' => $artikel['kategori_id'],
    'status' => $artikel['status'],
    'tag' => $artikel['tag'] ? array_map('trim', explode(",", $artikel['tag'])) : [],
    'isi' => $artikel['isi']
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old['judul'] = trim($_POST['judul'] ?? '');
    $old['kategori_id'] = trim($_POST['kategori_id'] ?? '');
    $old['status'] = trim($_POST['status'] ?? 'Draft');
    $old['tag'] = $_POST['tag'] ?? [];
    $old['isi'] = trim($_POST['isi'] ?? '');

    if ($old['judul'] === '') {
        $errors[] = "Judul artikel wajib diisi.";
    }
    if ($old['kategori_id'] === '') {
        $errors[] = "Kategori wajib dipilih.";
    }
    if ($old['isi'] === '') {
        $errors[] = "Isi artikel wajib diisi.";
    }

    if (empty($errors)) {
        $tagString = is_array($old['tag']) ? implode(", ", $old['tag']) : "";
        $katId = (int)$old['kategori_id'];
        if ($db->updateArtikel($id, $old['judul'], $katId, $old['status'], $tagString, $old['isi'])) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Artikel berhasil diperbarui.'];
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $errors[] = "Gagal memperbarui artikel.";
        }
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $old['judul']);
$form->addField("kategori_id", "Kategori", "select", $kategoriOptions, true, $old['kategori_id']);
$form->addField("status", "Status Publikasi", "radio", [
    "Publish" => "Publish",
    "Draft" => "Draft"
], true, $old['status']);
$form->addField("tag", "Tag Artikel", "checkbox", [
    "PHP" => "PHP",
    "OOP" => "OOP",
    "Web" => "Web",
    "Database" => "Database"
], false, $old['tag']);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $old['isi']);
?>
<div class="card">
    <div class="card-header">
        <h2>Ubah Artikel</h2>
        <a href="/lab10_php_oop/artikel/index" class="btn btn-secondary">&larr; Kembali</a>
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
