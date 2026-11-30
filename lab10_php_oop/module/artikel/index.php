<?php
$db = new Database();

// Hapus jika ada parameter ?hapus=id
if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    if ($db->deleteArtikel($idHapus)) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Artikel berhasil dihapus.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus artikel.'];
    }
    header("Location: /lab10_php_oop/artikel/index");
    exit;
}

$artikelList = $db->getAllArtikel();
?>
<div class="card">
    <div class="card-header">
        <h2>Daftar Artikel</h2>
        <a href="/lab10_php_oop/artikel/tambah" class="btn btn-primary">+ Tambah Artikel</a>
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
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tag</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($artikelList)): ?>
                <tr><td colspan="6">Belum ada data artikel.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($artikelList as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                            <small style="color:#64748b;"><?= htmlspecialchars(mb_strimwidth($row['isi'], 0, 80, '...'), ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'Publish' ? 'badge-publish' : 'badge-draft' ?>">
                                <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($row['tag'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-warning">Ubah</a>
                            <a href="/lab10_php_oop/artikel/index?hapus=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
