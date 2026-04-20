<?php
require_once("../dbConnection.php");

// Ambil id dari URL
$id_penulis = $_GET['id_penulis'];

// CEK apakah masih dipakai di tabel buku
$cek = mysqli_query($mysqli, "SELECT * FROM buku WHERE id_penulis='$id_penulis'");

if (mysqli_num_rows($cek) > 0) {
    // GAGAL
    header("Location: index.php?status=gagal_hapus");
} else {
    // BERHASIL
    mysqli_query($mysqli, "DELETE FROM penulis WHERE id_penulis='$id_penulis'");
    header("Location: index.php?status=berhasil_hapus");
}
exit();