<?php
require_once __DIR__ . '/../lab10_php_oop/class/Database.php';

try {
    $db = new Database();
    echo "<h3>1. Uji Koneksi Database</h3>";
    echo "<p style='color:green;'>Koneksi database berhasil!</p>";

    // Uji Insert
    if (isset($_GET['aksi']) && $_GET['aksi'] === 'tambah_uji') {
        $rand = rand(100, 999);
        $ok = $db->insertUser("User Uji $rand", "user$rand@example.com");
        echo $ok ? "<p>Berhasil menambah user uji.</p>" : "<p>Gagal menambah user uji.</p>";
    }

    // Uji Delete
    if (isset($_GET['hapus_id'])) {
        $id = (int)$_GET['hapus_id'];
        $ok = $db->deleteUser($id);
        echo $ok ? "<p>Berhasil menghapus user ID $id.</p>" : "<p>Gagal menghapus user.</p>";
    }

    echo "<h3>2. Daftar Users dari Database</h3>";
    echo "<p><a href='?aksi=tambah_uji'>+ Tambah 1 Data Uji Otomatis</a></p>";
    $users = $db->getAllUsers();
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";
    foreach ($users as $u) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td><a href='?hapus_id=" . (int)$u['id'] . "' onclick='return confirm("Hapus?")'>Hapus</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (RuntimeException $e) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
}
?>
