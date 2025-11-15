<?php
include 'config.php';

$error = '';
$inputs = ['nama_tanaman' => '', 'jenis' => '', 'harga' => '', 'stok' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dan simpan di $inputs
    $inputs['nama_tanaman'] = $_POST['nama_tanaman'];
    $inputs['jenis'] = $_POST['jenis'];
    $inputs['harga'] = $_POST['harga'];
    $inputs['stok'] = $_POST['stok'];

    // VALIDASI SERVER-SIDE
    if (empty($inputs['nama_tanaman']) || empty($inputs['jenis']) || empty($inputs['harga']) || empty($inputs['stok'])) {
        $error = "Semua field wajib diisi!";
    } 
    // Tambahkan validasi lain jika perlu
    // else if ($inputs['harga'] <= 0) {
    //     $error = "Harga harus lebih dari 0!";
    // }
    
    // Jika validasi lolos (tidak ada error)
    else {
        try {
            // Kueri SQL menggunakan kolom 'jenis'
            $sql = "INSERT INTO tanaman (nama_tanaman, jenis, harga, stok) 
                    VALUES (?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $inputs['nama_tanaman'], 
                $inputs['jenis'], 
                $inputs['harga'], 
                $inputs['stok']
            ]);
            
            header("Location: index.php");
            exit();
            
        } catch(PDOException $e) {
            // Ubah ini agar error-nya ditangkap oleh $error
            $error = "Error database: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tanaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>Formulir Tambah Tanaman Hias</h2>
    
    <?php if (!empty($error)): ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form action="tambah.php" method="POST">
        <p>
            <label>Nama Tanaman:</label>
            <input type="text" name="nama_tanaman" required 
                   value="<?php echo htmlspecialchars($inputs['nama_tanaman']); ?>">
        </p>
        <p>
            <label>Jenis:</label>
            <input type="text" name="jenis" required
                   value="<?php echo htmlspecialchars($inputs['jenis']); ?>">
        </p>
        <p>
            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="0.01" required
                   value="<?php echo htmlspecialchars($inputs['harga']); ?>">
        </p>
        <p>
            <label>Stok:</label>
            <input type="number" name="stok" required
                   value="<?php echo htmlspecialchars($inputs['stok']); ?>">
        </p>
        <p>
            <button type="submit">Simpan Data</button>
        </p>
    </form>
    
    <a href="index.php" class="back-link">Kembali ke Daftar</a>

</div> </body>
</html>