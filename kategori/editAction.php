<?php
require_once("../dbConnection.php");

if (isset($_POST['update'])) {

    $id_kategori   = mysqli_real_escape_string($mysqli, $_POST['id_kategori']);
    $nama_kategori = mysqli_real_escape_string($mysqli, $_POST['nama_kategori']);

    // VALIDASI
    if (empty($nama_kategori)) {
        header("Location: index.php?status=edit_kosong");
    } else {

        // UPDATE
        $result = mysqli_query($mysqli, 
            "UPDATE kategori 
             SET nama_kategori='$nama_kategori' 
             WHERE id_kategori='$id_kategori'"
        );

        if ($result) {
            header("Location: index.php?status=edit_sukses");
        } else {
            header("Location: index.php?status=edit_gagal");
        }
    }
    exit();
}
?>