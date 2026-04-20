<?php
require_once("../dbConnection.php");

if (isset($_POST['update'])) {

    $id_penerbit   = mysqli_real_escape_string($mysqli, $_POST['id_penerbit']);
    $nama_penerbit = mysqli_real_escape_string($mysqli, $_POST['nama_penerbit']);
    $alamat        = mysqli_real_escape_string($mysqli, $_POST['alamat']);

    // VALIDASI
    if (empty($nama_penerbit) || empty($alamat)) {
        header("Location: index.php?status=edit_kosong");
    } else {

        // UPDATE
        $result = mysqli_query($mysqli, "
            UPDATE penerbit SET
            nama_penerbit='$nama_penerbit',
            alamat='$alamat'
            WHERE id_penerbit='$id_penerbit'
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