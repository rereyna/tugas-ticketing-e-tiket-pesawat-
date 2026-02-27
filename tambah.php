<?php
require 'functions.php';
if(isset($_POST['submit'])){
    if(tambah_tiket($_POST, $_FILES['foto']) > 0){
        echo "<script>alert('Tiket berhasil ditambahkan!');document.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tiket</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-card">
<h2>Tambah Tiket Baru</h2>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Tujuan</label>
        <input type="text" name="tujuan" required>
    </div>
    <div class="form-group">
        <label>Maskapai</label>
        <input type="text" name="maskapai" required>
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" required>
    </div>
    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" required>
    </div>
    <div class="form-group">
        <label>Foto Tiket / Maskapai</label>
        <input type="file" name="foto" accept="image/*" required>
    </div>
    <div class="form-group">
        <label>Harga Promo (Opsional)</label>
        <input type="number" name="harga_promo" placeholder="Rp">
    </div>

    <button type="submit" name="submit" class="btn-submit">Simpan Tiket</button>
</form>

<a href="index.php" class="back-link">← Kembali</a>
</div>
</body>
</html>