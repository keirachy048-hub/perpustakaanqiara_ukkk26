<?php
require_once("../dbConnection.php");

$limit = 2;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$keyword = isset($_GET['search']) ? $_GET['search'] : "";
$where = "";
if ($keyword != "") {
    $where = "WHERE 
        nama_penerbit LIKE '%$keyword%' 
        OR alamat LIKE '%$keyword%'";
}

$count = mysqli_query($mysqli, 
    "SELECT COUNT(*) AS total FROM penerbit $where"
);

$total = mysqli_fetch_assoc($count)['total'];
$total_page = ceil($total / $limit);

$result = mysqli_query($mysqli, 
    "SELECT * FROM penerbit 
     $where 
     ORDER BY id_penerbit DESC 
     LIMIT $start, $limit"
);

$jumlah_data = mysqli_num_rows($result);
$prev = ($page > 1) ? $page - 1 : 1;
$next = ($page < $total_page) ? $page + 1 : $total_page;
?>

<html>
<head>
    <title>Penerbit</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-container">
        <div class="logo">📚 LiteraHub 📚</div>

        <div class="menu">
            <a href="../index.php">Home</a>
            <a href="../kategori">Kategori</a>
            <a class="active" href="index.php">Penerbit</a>
            <a href="../penulis">Penulis</a>
        </div>
    </div>
</div>

<h3> Daftar Penerbit</h3>

<div class="top-bar">
    <a href="add.php" class="btn-add">+ Tambah</a>

    <form method="GET" class="form-search">
        <input type="text" name="search" placeholder="Search..." value="<?= $keyword ?>">
        <button type="submit">Cari</button>
    </form>
</div>


<table class="table-book">
    <tr>
        <th>Nama Penerbit</th>
        <th>Alamat</th>
        <th>Action</th>
    </tr>

    <?php while ($res = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $res['nama_penerbit'] ?></td>
            <td><?= $res['alamat'] ?></td>
            <td>
                <a class="edit" href="edit.php?id_penerbit=<?= $res['id_penerbit'] ?>">Edit</a>
                &nbsp;|&nbsp;
                <a class="delete" 
                   href="delete.php?id_penerbit=<?= $res['id_penerbit'] ?>" 
                   onclick="return confirm('Yakin ingin menghapus?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>
<br>

<div class="pagination-wrapper">
	<?php if ($page > 1): ?>
		<a href="?page=<?= $prev ?>&search=<?= $keyword ?>" class="pagination-btn">
			Previous
		</a>
	<?php else: ?>
		<a class="pagination-btn disabled">Previous</a>
	<?php endif; ?>

    <span class="page-info">Halaman <?= $page ?> dari <?= $total_page ?></span>

	<?php if ($page < $total_page): ?>
    <a href="?page=<?= $next ?>&search=<?= $keyword ?>" class="pagination-btn">
        Next
    </a>
	<?php else: ?>
		<a class="pagination-btn disabled">Next</a>
	<?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['status'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {

    <?php if ($_GET['status'] == 'gagal_hapus'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Penerbit masih digunakan di data buku!',
            confirmButtonText: 'OK',
            position: 'center'
        });
    <?php elseif ($_GET['status'] == 'berhasil_hapus'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Penerbit berhasil dihapus',
            timer: 2000,
            showConfirmButton: false,
            position: 'center'
        });
    <?php endif; ?>

});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['status'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {

    <?php if ($_GET['status'] == 'edit_sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Penerbit berhasil diupdate',
            timer: 2000,
            showConfirmButton: false,
            position: 'center'
        });

    <?php elseif ($_GET['status'] == 'edit_gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Penerbit gagal diupdate'
        });

    <?php elseif ($_GET['status'] == 'edit_kosong'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Nama dan alamat tidak boleh kosong'
        });

    <?php endif; ?>

});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['status'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {

    <?php if ($_GET['status'] == 'tambah_sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Penerbit berhasil ditambahkan',
            timer: 2000,
            showConfirmButton: false,
            position: 'center'
        });

    <?php elseif ($_GET['status'] == 'tambah_gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Penerbit gagal ditambahkan'
        });

    <?php elseif ($_GET['status'] == 'tambah_kosong'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Nama Penerbit tidak boleh kosong'
        });

    <?php endif; ?>

});
</script>
<?php endif; ?>
</body>
</html>