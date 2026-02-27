<?php
require 'functions.php';
$id = $_GET['id'];
if(hapus_tiket($id) > 0){
    echo "<script>alert('Tiket berhasil dihapus!');document.location.href='index.php';</script>";
}
?>