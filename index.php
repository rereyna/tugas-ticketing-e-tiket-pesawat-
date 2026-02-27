<?php
require 'functions.php';
$tiket = get_tiket();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Tiket Pesawat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Daftar Tiket Pesawat</h1>

<div class="ticket-grid">
<?php foreach($tiket as $t): ?>
    <div class="ticket-card">
        <?php if($t['stok'] <= 3): ?>
            <span class="badge badge-stock">Hampir Habis!</span>
        <?php endif; ?>

        <?php if(!empty($t['harga_promo']) && $t['harga_promo'] < $t['harga']): ?>
            <span class="badge badge-promo">Promo Maksimal!</span>
        <?php endif; ?>

        <img src="uploads/<?= $t['foto']; ?>" alt="<?= $t['maskapai']; ?>">
        <h3><?= $t['tujuan']; ?></h3>
        <p>Maskapai: <?= $t['maskapai']; ?></p>
        <p>
            <?php if(!empty($t['harga_promo']) && $t['harga_promo'] < $t['harga']): ?>
                <span class="harga-lama">Rp <?= number_format($t['harga'],0,',','.'); ?></span>
                <span class="harga-promo-text">Rp <?= number_format($t['harga_promo'],0,',','.'); ?></span>
            <?php else: ?>
                Rp <?= number_format($t['harga'],0,',','.'); ?>
            <?php endif; ?>
        </p>
        <p>Stok: <?= $t['stok']; ?></p>
        <a href="edit.php?id=<?= $t['id']; ?>" class="edit">Edit</a>
        <a href="hapus.php?id=<?= $t['id']; ?>" class="hapus" onclick="return confirm('Yakin mau hapus tiket ini?')">Hapus</a>
    </div>
<?php endforeach; ?>
</div>

<a href="tambah.php" class="tambah">+ Tambah Tiket</a>
</body>
</html>