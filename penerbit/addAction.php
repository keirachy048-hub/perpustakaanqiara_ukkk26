<?php
require_once("../dbConnection.php");

if (isset($_POST['submit'])) {

    $nama_penerbit = mysqli_real_escape_string($mysqli, $_POST['nama_penerbit']);
    $alamat        = mysqli_real_escape_string($mysqli, $_POST['alamat']);

    // VALIDASI
    if (empty($nama_penerbit) || empty($alamat)) {
        header("Location: index.php?status=tambah_kosong");
    } else {

        $result = mysqli_query($mysqli, "
            INSERT INTO penerbit (nama_penerbit, alamat)
            VALUES ('$nama_penerbit', '$alamat')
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