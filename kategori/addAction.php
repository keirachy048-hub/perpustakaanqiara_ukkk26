<?php
require_once("../dbConnection.php");

if (isset($_POST['submit'])) {

    $nama_kategori = mysqli_real_escape_string($mysqli, $_POST['nama_kategori']);

    // VALIDASI
    if (empty($nama_kategori)) {
        header("Location: index.php?status=tambah_kosong");
    } else {

        $result = mysqli_query($mysqli,
            "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')"
        );

        if ($result) {
            header("Location: index.php?status=tambah_sukses");
        } else {
            header("Location: index.php?status=tambah_gagal");
        }
    }
    exit();
}
?>