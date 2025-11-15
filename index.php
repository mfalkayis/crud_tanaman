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
    <title>Koleksi Tanaman Hias</title>
    <style>
        body { font-family: sans-serif; margin: 2em; background-color: #f9f9f9; }
        h1 { color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .action-links a { margin-right: 10px; text-decoration: none; color: #337ab7; }
        .action-links a.delete { color: #d9534f; }
        
        /* Navigasi atas */
        .nav-bar { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .add-link { display: inline-block; padding: 10px 15px; background-color: #5cb85c; color: white; text-decoration: none; border-radius: 4px; }
        
        /* Form Pencarian */
        .search-form { display: flex; }
        .search-form input[type="text"] { padding: 10px; border: 1px solid #ddd; border-radius: 4px 0 0 4px; }
        .search-form button { padding: 10px 15px; border: none; background-color: #337ab7; color: white; border-radius: 0 4px 4px 0; cursor: pointer; }
    </style>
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