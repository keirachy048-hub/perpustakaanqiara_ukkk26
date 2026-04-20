<?php
require_once("../dbConnection.php");

if (isset($_POST['update'])) {

    $id_penulis   = mysqli_real_escape_string($mysqli, $_POST['id_penulis']);
    $nama_penulis = mysqli_real_escape_string($mysqli, $_POST['nama_penulis']);
    $biodata      = mysqli_real_escape_string($mysqli, $_POST['biodata']);

    // VALIDASI
    if (empty($nama_penulis) || empty($biodata)) {
        header("Location: index.php?status=edit_kosong");
    } else {

        // UPDATE
        $result = mysqli_query($mysqli, "
            UPDATE penulis SET
            nama_penulis='$nama_penulis',
            biodata='$biodata'
            WHERE id_penulis='$id_penulis'
        ");

        if ($result) {
            header("Location: index.php?status=edit_sukses");
        } else {
            header("Location: index.php?status=edit_gagal");
        }
    }
    exit();
}
?>