<?php
session_start();
include 'koneksi.php';

$nisn = $_SESSION['nisn'];
$id_kategori = $_POST['id_kategori'];
$laporan = $_POST['laporan'];

// Cek jika ada foto yang diupload
$foto = $_FILES['foto']['name'];
if($foto != "") {
    $ekstensi = array('png','jpg','jpeg');
    $x = explode('.', $foto);
    $extension = strtolower(end($x));
    $file_tmp = $_FILES['foto']['tmp_name'];
    $nama_baru = date('dmYHis').$foto; // Biar nama file tidak kembar

    if(in_array($extension, $ekstensi) === true){
        move_uploaded_file($file_tmp, 'uploads/'.$nama_baru);
        mysqli_query($conn, "INSERT INTO aspirasi (nisn, id_kategori, laporan, foto, status) VALUES ('$nisn', '$id_kategori', '$laporan', '$nama_baru', 'menunggu')");
    }
} else {
    mysqli_query($conn, "INSERT INTO aspirasi (nisn, id_kategori, laporan, foto, status) VALUES ('$nisn', '$id_kategori', '$laporan', NULL, 'menunggu')");
}

header("location:dashboard_siswa.php?pesan=berhasil");
?>