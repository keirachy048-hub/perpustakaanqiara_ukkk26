<?php
require_once("../dbConnection.php");

$id_kategori = $_GET['id_kategori'];

// cek apakah dipakai
$cek = mysqli_query($mysqli, "SELECT * FROM buku WHERE id_kategori='$id_kategori'");

if (mysqli_num_rows($cek) > 0) {
    // GAGAL → kirim status
    header("Location: index.php?status=gagal_hapus");
} else {
    // BERHASIL
    mysqli_query($mysqli, "DELETE FROM kategori WHERE id_kategori='$id_kategori'");
    header("Location: index.php?status=berhasil_hapus");
}
exit();