<?php
$db = new Database();

if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    if ($db->deleteUser($idHapus)) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pengguna berhasil dihapus.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal menghapus pengguna.'];
    }
    header("Location: /lab10_php_oop/user/index");
    exit;
}

$users = $db->getAllUsers();
?>
<div class="card">
    <div class="card-header">
        <h2>Daftar Pengguna</h2>
        <a href="/lab10_php_oop/user/tambah" class="btn btn-primary">+ Tambah Pengguna</a>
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
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="4">Belum ada data pengguna.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/lab10_php_oop/user/index?hapus=<?= (int)$u['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
