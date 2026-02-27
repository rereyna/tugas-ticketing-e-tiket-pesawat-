<?php
require 'functions.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM tiket WHERE id=$id");
$tiket = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $tujuan = $_POST['tujuan'];
    $maskapai = $_POST['maskapai'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $harga_promo = $_POST['harga_promo'] ?? null;

    // cek apakah user ganti foto
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){
        $foto = upload_foto($_FILES['foto']);
        if($foto){
            // hapus foto lama
            if($tiket['foto'] && file_exists("uploads/".$tiket['foto'])){
                unlink("uploads/".$tiket['foto']);
            }
        }
    } else {
        $foto = $tiket['foto'];
    }

    mysqli_query($conn, "UPDATE tiket SET 
        tujuan='$tujuan',
        maskapai='$maskapai',
        harga='$harga',
        stok='$stok',
        foto='$foto',
        harga_promo='$harga_promo'
        WHERE id=$id
    ");

    echo "<script>alert('Tiket berhasil diupdate!');document.location.href='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-card">
<h2>Edit Tiket</h2>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Tujuan</label>
        <input type="text" name="tujuan" value="<?= $tiket['tujuan']; ?>" required>
    </div>
    <div class="form-group">
        <label>Maskapai</label>
        <input type="text" name="maskapai" value="<?= $tiket['maskapai']; ?>" required>
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" value="<?= $tiket['harga']; ?>" required>
    </div>
    <div class="form-group">
        <label>Harga Promo (Opsional)</label>
        <input type="number" name="harga_promo" value="<?= $tiket['harga_promo']; ?>" placeholder="Rp">
    </div>
    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" value="<?= $tiket['stok']; ?>" required>
    </div>
    <div class="form-group">
        <label>Foto Tiket / Maskapai (biar tampil baru)</label>
        <input type="file" name="foto" accept="image/*">
    </div>

    <button type="submit" name="submit" class="btn-submit">Update Tiket</button>
</form>

<a href="index.php" class="back-link">← Kembali</a>
</div>
</body>
</html>