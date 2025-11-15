<?php
// 1. Sertakan file config.php
include 'config.php';

// 2. Cek apakah form sudah disubmit (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari form
    $nama = $_POST['nama_tanaman'];
    $jenis = $_POST['jenis_tanaman'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    try {
        // 3. Buat kueri INSERT (Prepared Statement)
        $sql = "INSERT INTO tanaman (nama_tanaman, jenis_tanaman, harga, stok) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $jenis, $harga, $stok]);
        
        // 4. Redirect kembali ke halaman index.php setelah berhasil
        header("Location: index.php");
        exit();
        
    } catch(PDOException $e) {
        // Jika terjadi error
        echo "Error: " . $e->getMessage();
    }
}
// 5. Jika bukan method POST (artinya pengguna baru membuka halaman),
//    tampilkan formulir HTML di bawah ini.
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tanaman</title>
    <style>
        /* (CSS Sederhana untuk form) */
        body { font-family: sans-serif; margin: 2em; }
        form { max-width: 400px; border: 1px solid #ddd; padding: 20px; border-radius: 5px; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #5cb85c; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Formulir Tambah Tanaman Hias</h2>
    
    <form action="tambah.php" method="POST">
        <p>
            <label>Nama Tanaman:</label>
            <input type="text" name="nama_tanaman" required>
        </p>
        <p>
            <label>Jenis Tanaman:</label>
            <input type="text" name="jenis_tanaman">
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" required>
        </p>
        <p>
            <label>Stok:</label>
            <input type="number" name="stok" required>
        </p>
        <p>
            <button type="submit">Simpan Data</button>
        </p>
    </form>
    
    <a href="index.php">Kembali ke Daftar</a>
</body>
</html>