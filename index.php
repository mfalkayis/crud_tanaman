<?php
include 'config.php';

// 1. Inisialisasi keyword pencarian
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

// 2. Logika Kueri SQL dengan Pencarian
if (!empty($keyword)) {
    // 2a. JIKA ADA KEYWORD: Gunakan prepared statement untuk keamanan
    $sql = "SELECT * FROM tanaman 
            WHERE nama_tanaman LIKE ? OR jenis LIKE ? 
            ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    
    // 3. Bind parameter keyword. Tanda % adalah wildcard SQL.
    $search_param = "%" . $keyword . "%";
    $stmt->execute([$search_param, $search_param]);

} else {
    // 2b. JIKA TIDAK ADA KEYWORD: Ambil semua data seperti biasa
    $sql = "SELECT * FROM tanaman ORDER BY id DESC";
    $stmt = $pdo->query($sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Tanaman Hias</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Data Koleksi Tanaman Hias</h1>
    
    <div class="nav-bar">
        <a href="tambah.php" class="add-link">Tambah Tanaman Baru</a>
        
        <form action="index.php" method="GET" class="search-form">
            <input type="text" name="keyword" placeholder="Cari nama atau jenis..." 
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">Cari</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Tanaman</th>
                <th>Jenis</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Tgl Ditambahkan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 5. Looping data hasil pencarian (atau data utuh)
            while ($row = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_tanaman']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                echo "<td>" . number_format($row['harga'], 2, ',', '.') . "</td>";
                echo "<td>" . htmlspecialchars($row['stok']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tgl_ditambahkan']) . "</td>";
                echo "<td class='action-links'>";
                echo "<a href='edit.php?id=" . $row['id'] . "'>Edit</a>";
                echo "<a href='hapus.php?id=" . $row['id'] . "' class='delete'
                         onclick='return confirm(\"Yakin ingin menghapus data ini?\");'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
            // 6. Tampilkan pesan jika data tidak ditemukan
            if ($stmt->rowCount() == 0) {
                echo '<tr><td colspan="7" style="text-align: center;">Data tidak ditemukan.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>