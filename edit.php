<?php
include 'config.php';

$error = '';
// Inisialisasi variabel untuk menampung data form
$form_data = ['id' => '', 'nama_tanaman' => '', 'jenis' => '', 'harga' => '', 'stok' => ''];

// ===============================================
// BAGIAN 1: PROSES UPDATE (POST)
// ===============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form, masukkan ke $form_data
    $form_data['id'] = $_POST['id'];
    $form_data['nama_tanaman'] = $_POST['nama_tanaman'];
    $form_data['jenis'] = $_POST['jenis'];
    $form_data['harga'] = $_POST['harga'];
    $form_data['stok'] = $_POST['stok'];

    // 2. VALIDASI SERVER-SIDE
    if (empty($form_data['nama_tanaman']) || empty($form_data['jenis']) || empty($form_data['harga']) || empty($form_data['stok'])) {
        $error = "Semua field wajib diisi!";
    } 
    // Tambahkan validasi lain jika perlu, contoh:
    // else if ($form_data['harga'] <= 0) {
    //     $error = "Harga harus lebih dari 0!";
    // }
    
    // 3. Jika validasi lolos (tidak ada error)
    if (empty($error)) {
        try {
            // Buat kueri UPDATE (Prepared Statement)
            $sql = "UPDATE tanaman 
                    SET nama_tanaman = ?, jenis = ?, harga = ?, stok = ? 
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $form_data['nama_tanaman'], 
                $form_data['jenis'], 
                $form_data['harga'], 
                $form_data['stok'], 
                $form_data['id']
            ]);
            
            // Redirect kembali ke index.php
            header("Location: index.php");
            exit();
            
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    // Jika validasi GAGAL, $error akan berisi pesan,
    // dan skrip akan lanjut ke HTML di bawah untuk menampilkan form
    // dengan data $form_data (dari POST) yang sudah diisi.

// ========================================================
// BAGIAN 2: TAMPILKAN FORM (GET)
// ========================================================
} else if (isset($_GET['id'])) {
    // 1. Ambil data dari database
    try {
        $id = $_GET['id'];
        $sql = "SELECT * FROM tanaman WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        $tanaman = $stmt->fetch();
        
        if ($tanaman) {
            // 2. Jika data ditemukan, isi $form_data dari database
            $form_data = $tanaman;
        } else {
            // Jika data tidak ditemukan, redirect
            header("Location: index.php");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
        die($error); // Hentikan jika query gagal
    }
} else {
    // Jika tidak ada ID di URL, redirect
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
        body { font-family: sans-serif; margin: 2em; background-color: #f9f9f9; }
        .form-container { max-width: 400px; margin: auto; background: white; border: 1px solid #ddd; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #337ab7; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .error-msg { color: red; background: #ffebee; border: 1px solid #d9534f; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .back-link { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Formulir Edit Tanaman Hias</h2>
    
    <?php if (!empty($error)): ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form action="edit.php" method="POST">
        
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($form_data['id']); ?>">
        
        <p>
            <label>Nama Tanaman:</label>
            <input type="text" name="nama_tanaman" value="<?php echo htmlspecialchars($form_data['nama_tanaman']); ?>" required>
        </p>
        <p>
            <label>Jenis:</label>
            <input type="text" name="jenis" value="<?php echo htmlspecialchars($form_data['jenis']); ?>" required>
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="0.01" value="<?php echo htmlspecialchars($form_data['harga']); ?>" required>
        </p>
        <p>
            <label>Stok:</label>
            <input type="number" name="stok" value="<?php echo htmlspecialchars($form_data['stok']); ?>" required>
        </p>
        <p>
            <button type="submit">Update Data</button>
        </p>
    </form>
    
    <a href="index.php" class="back-link">Kembali ke Daftar</a>
</div>
</body>
</html>