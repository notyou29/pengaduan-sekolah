<?php 
session_start();
include 'koneksi.php';

$nisn     = $_POST['nisn'];
$password = $_POST['password'];

$login = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn' AND password='$password'");
$cek   = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);
    $_SESSION['nisn']   = $nisn;
    $_SESSION['nama']   = $data['nama'];
    $_SESSION['status'] = "login_siswa";
    // INI YANG BIKIN NOT FOUND KALAU SALAH TULIS:
    header("location:dashboard_siswa.php");
} else {
    echo "<script>alert('Gagal Login!'); window.location='index.php';</script>";
}
?>