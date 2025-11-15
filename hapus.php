<?php
// 1. Sertakan file config.php
include 'config.php';

// 2. Cek apakah ID ada di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 3. Buat kueri DELETE (Prepared Statement)
        $sql = "DELETE FROM tanaman WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        // 4. Redirect kembali ke index.php
        header("Location: index.php");
        exit();
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    // Jika tidak ada ID, redirect ke index.php
    header("Location: index.php");
    exit();
}
?>