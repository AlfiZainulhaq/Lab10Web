<?php
$db = new Database();

if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    if ($db->deleteKategori($idHapus)) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Kategori berhasil dihapus.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus kategori.'];
    }
    header("Location: /lab10_php_oop/kategori/index");
    exit;
}

$kategoriList = $db->getAllKategori();
?>
<div class="card">
    <div class="card-header">
        <h2>Daftar Kategori</h2>
        <a href="/lab10_php_oop/kategori/tambah" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($_SESSION['flash']['msg'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($kategoriList)): ?>
                <tr><td colspan="4">Belum ada data kategori.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($kategoriList as $kat): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><?= htmlspecialchars($kat['keterangan'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$kat['id'] ?>" class="btn btn-warning">Ubah</a>
                            <a href="/lab10_php_oop/kategori/index?hapus=<?= (int)$kat['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
