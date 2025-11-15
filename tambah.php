<?php
include 'config.php';

$error = '';
$inputs = ['nama_tanaman' => '', 'jenis' => '', 'harga' => '', 'stok' => ''];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- PERUBAHAN VARIABEL DAN KOLOM ---
    $inputs['nama_tanaman'] = $_POST['nama_tanaman'];
    $inputs['jenis'] = $_POST['jenis']; // Diambil dari form 'jenis'
    $inputs['harga'] = $_POST['harga'];
    $inputs['stok'] = $_POST['stok'];

    if (empty($inputs['nama_tanaman']) || empty($inputs['jenis']) || empty($inputs['harga']) || empty($inputs['stok'])) {
        $error = "Semua field wajib diisi!";
    }

    else {
        try {
        // Kueri SQL menggunakan kolom 'jenis'
        $sql = "INSERT INTO tanaman (nama_tanaman, jenis, harga, stok) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        // Urutan variabel disesuaikan
        $stmt->execute([
            $inputs['nama_tanaman'], 
            $inputs['jenis'], 
            $inputs['harga'], 
            $inputs['stok']
        ]);
        
        header("Location: index.php");
        exit();
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    }
    
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tanaman</title>
    <style>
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
            <label>Jenis:</label>
            <input type="text" name="jenis" required>
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="0.01" required>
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