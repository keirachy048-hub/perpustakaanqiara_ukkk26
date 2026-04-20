<?php
require_once("../dbConnection.php");

// Ambil id dari URL
$id_penerbit = $_GET['id_penerbit'];

// CEK apakah masih dipakai di tabel buku
$cek = mysqli_query($mysqli, "SELECT * FROM buku WHERE id_penerbit='$id_penerbit'");

if (mysqli_num_rows($cek) > 0) {
    // GAGAL hapus
    header("Location: index.php?status=gagal_hapus");
} else {
    // BERHASIL hapus
    mysqli_query($mysqli, "DELETE FROM penerbit WHERE id_penerbit='$id_penerbit'");
    header("Location: index.php?status=berhasil_hapus");
}
exit();