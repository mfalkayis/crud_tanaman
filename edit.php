<?php
include 'config.php';
$tanaman = null;

// ===============================================
// BAGIAN 1: PROSES UPDATE (POST)
// ===============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- PERUBAHAN VARIABEL DAN KOLOM ---
    $id = $_POST['id'];
    $nama = $_POST['nama_tanaman'];
    $jenis = $_POST['jenis']; // Diambil dari form 'jenis'
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    try {
        // Kueri SQL menggunakan kolom 'jenis'
        $sql = "UPDATE tanaman 
                SET nama_tanaman = ?, jenis = ?, harga = ?, stok = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $jenis, $harga, $stok, $id]);
        
        header("Location: index.php");
        exit();
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// ========================================================
// BAGIAN 2: TAMPILKAN FORM (GET)
// ========================================================
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $sql = "SELECT * FROM tanaman WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $tanaman = $stmt->fetch();
        
        if (!$tanaman) {
            header("Location: index.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        die();
    }
} else {
    header("Location: index.php");
    exit();
}
if (!$tanaman) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Tanaman</title>
    <style>
        body { font-family: sans-serif; margin: 2em; }
        form { max-width: 400px; border: 1px solid #ddd; padding: 20px; border-radius: 5px; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #337ab7; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Formulir Edit Tanaman Hias</h2>
    
    <form action="edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $tanaman['id']; ?>">
        
        <p>
            <label>Nama Tanaman:</label>
            <input type="text" name="nama_tanaman" value="<?php echo htmlspecialchars($tanaman['nama_tanaman']); ?>" required>
        </p>
        <p>
            <label>Jenis:</label>
            <input type="text" name="jenis" value="<?php echo htmlspecialchars($tanaman['jenis']); ?>" required>
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="0.01" value="<?php echo htmlspecialchars($tanaman['harga']); ?>" required>
        </p>
        <p>
            <label>Stok:</label>
            <input type="number" name="stok" value="<?php echo htmlspecialchars($tanaman['stok']); ?>" required>
        </p>
        <p>
            <button type="submit">Update Data</button>
        </p>
    </form>
    
    <a href="index.php">Kembali ke Daftar</a>
</body>
</html>