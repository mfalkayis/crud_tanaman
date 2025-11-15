<?php
include 'config.php';

$sql = "SELECT * FROM tanaman ORDER BY id DESC";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koleksi Tanaman Hias</title>
    <style>
        body { font-family: sans-serif; margin: 2em; background-color: #f9f9f9; }
        table { border-collapse: collapse; width: 100%; box-shadow: 0 2px 3px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .action-links a { margin-right: 10px; text-decoration: none; color: #337ab7; }
        .action-links a.delete { color: #d9534f; }
        .add-link { margin-bottom: 20px; display: inline-block; padding: 10px 15px; background-color: #5cb85c; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>Data Koleksi Tanaman Hias</h1>
    
    <a href="tambah.php" class="add-link">Tambah Tanaman Baru</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Tanaman</th>
                <th>Jenis</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_tanaman']) . "</td>";
                // --- PERUBAHAN DI SINI ---
                echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                // Tipe data DECIMAL akan diformat dengan 2 angka di belakang koma
                echo "<td>" . number_format($row['harga'], 2, ',', '.') . "</td>";
                echo "<td>" . htmlspecialchars($row['stok']) . "</td>";
                echo "<td class='action-links'>";
                echo "<a href='edit.php?id=" . $row['id'] . "'>Edit</a>";
                echo "<a href='hapus.php?id=" . $row['id'] . "' class='delete'
                         onclick='return confirm(\"Yakin ingin menghapus data ini?\");'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>