<?php
require_once("../dbConnection.php");

if (isset($_POST['submit'])) {

    $nama_penulis = mysqli_real_escape_string($mysqli, $_POST['nama_penulis']);
    $biodata      = mysqli_real_escape_string($mysqli, $_POST['biodata']);

    // VALIDASI
    if (empty($nama_penulis) || empty($biodata)) {
        header("Location: index.php?status=tambah_kosong");
    } else {

        $result = mysqli_query($mysqli, "
            INSERT INTO penulis (nama_penulis, biodata)
            VALUES ('$nama_penulis', '$biodata')
        ");

        if ($result) {
            header("Location: index.php?status=tambah_sukses");
        } else {
            header("Location: index.php?status=tambah_gagal");
        }
    }
    exit();
}
?>