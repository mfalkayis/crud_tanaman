<?php
include 'config.php';

// Inisialisasi variabel $tanaman
$tanaman = null;

// ===============================================
// BAGIAN 1: LOGIKA PROSES UPDATE (JIKA METHOD POST)
// ===============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil semua data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama_tanaman'];
    $jenis = $_POST['jenis_tanaman'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    try {
        // Buat kueri UPDATE (Prepared Statement)
        $sql = "UPDATE tanaman 
                SET nama_tanaman = ?, jenis_tanaman = ?, harga = ?, stok = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $jenis, $harga, $stok, $id]);
        
        // Redirect kembali ke index.php
        header("Location: index.php");
        exit();
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// ========================================================
// BAGIAN 2: LOGIKA TAMPILKAN FORM (JIKA METHOD GET ATAU GAGAL POST)
// ========================================================

// Cek apakah ada ID di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        // Ambil data tanaman berdasarkan ID
        $sql = "SELECT * FROM tanaman WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        $tanaman = $stmt->fetch();
        
        // Jika data tidak ditemukan, redirect ke index
        if (!$tanaman) {
            header("Location: index.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        die();
    }
} else {
    // Jika tidak ada ID di URL, redirect ke index
    header("Location: index.php");
    exit();
}
// Jika $tanaman masih null (misalnya error query), redirect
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
            <label>Jenis Tanaman:</label>
            <input type="text" name="jenis_tanaman" value="<?php echo htmlspecialchars($tanaman['jenis_tanaman']); ?>">
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" value="<?php echo htmlspecialchars($tanaman['harga']); ?>" required>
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