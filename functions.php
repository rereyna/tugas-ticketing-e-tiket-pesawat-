<?php
$conn = mysqli_connect("localhost", "root", "", "tiketpesawat");
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());

function get_tiket() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM tiket");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah_tiket($data, $file) {
    global $conn;
    $harga_promo = htmlspecialchars($data['harga_promo']);
     if($harga_promo > 0){
        $harga_promo = $harga_promo;
    } else {
        $harga_promo = null;
    }

    $tujuan = htmlspecialchars($data['tujuan']);
    $maskapai = htmlspecialchars($data['maskapai']);
    $harga = htmlspecialchars($data['harga']);
    $stok = htmlspecialchars($data['stok']);

    $foto = upload_foto($file);
    if (!$foto) return false;

    mysqli_query($conn, "INSERT INTO tiket (tujuan, maskapai, harga, stok, foto, harga_promo) 
        VALUES ('$tujuan', '$maskapai', '$harga', '$stok', '$foto', '$harga_promo')");
    return mysqli_affected_rows($conn);
}

function hapus_tiket($id){
    global $conn;
    $t = mysqli_query($conn, "SELECT foto FROM tiket WHERE id=$id");
    $tiket = mysqli_fetch_assoc($t);
    if($tiket['foto'] && file_exists("uploads/".$tiket['foto'])){
        unlink("uploads/".$tiket['foto']);
    }

    mysqli_query($conn, "DELETE FROM tiket WHERE id=$id");
    return mysqli_affected_rows($conn);
}

function upload_foto($file) {
    $namaFile = $file['name'];
    $ukuranFile = $file['size'];
    $tmpName = $file['tmp_name'];
    $error = $file['error'];

    $ekstensiValid = ['jpg','jpeg','png'];
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if($error === 4){
        echo "<script>alert('Pilih foto dulu!');</script>";
        return false;
    }

    if(!in_array($ekstensi, $ekstensiValid)){
        echo "<script>alert('Yang diupload harus JPG/PNG!');</script>";
        return false;
    }

    if($ukuranFile > 2000000){
        echo "<script>alert('Ukuran foto max 2MB');</script>";
        return false;
    }

    $namaBaru = uniqid() . "." . $ekstensi;
    move_uploaded_file($tmpName, 'uploads/' . $namaBaru);
    return $namaBaru;
}

function update_tiket($data, $file, $id) {
    global $conn;

    $tujuan = htmlspecialchars($data['tujuan']);
    $maskapai = htmlspecialchars($data['maskapai']);
    $harga = htmlspecialchars($data['harga']);
    $stok = htmlspecialchars($data['stok']);

    
    if($file['foto']['error'] === 0){
        $foto = upload_foto($file['foto']);
        if($foto){
          
            $t = mysqli_query($conn, "SELECT foto FROM tiket WHERE id=$id");
            $tiket = mysqli_fetch_assoc($t);
            if($tiket['foto'] && file_exists("uploads/".$tiket['foto'])){
                unlink("uploads/".$tiket['foto']);
            }
        }
    } else {
        $t = mysqli_query($conn, "SELECT foto FROM tiket WHERE id=$id");
        $tiket = mysqli_fetch_assoc($t);
        $foto = $tiket['foto'];
    }

    mysqli_query($conn, "UPDATE tiket SET 
        tujuan='$tujuan',
        maskapai='$maskapai',
        harga='$harga',
        stok='$stok',
        foto='$foto'
        WHERE id=$id
    ");

    return mysqli_affected_rows($conn);
}
?>