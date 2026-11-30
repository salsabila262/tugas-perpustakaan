<?php
// NIM      : 250302061
// NAMA     : SALSABILA APSARINI ARDININGRUM
// PERTEMUAN: 10
require_once "koneksi.php";

$id = $_POST['id'];
$no_anggota = $_POST['no_anggota'];
$nama_lengkap = $_POST['nama_lengkap'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jenis_anggota = $_POST['jenis_anggota'];
$alamat = $_POST['alamat'];

$sql = "UPDATE anggota SET
        no_anggota = '$no_anggota',
        nama_lengkap = '$nama_lengkap',
        email = '$email',
        no_hp = '$no_hp',
        jenis_anggota = '$jenis_anggota',
        alamat = '$alamat'
        WHERE id = $id";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("Location: data.php");
    exit;
} else {
    echo "Data gagal diupdate.";
}
?>