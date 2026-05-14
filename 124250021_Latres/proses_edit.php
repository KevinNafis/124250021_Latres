<?php
session_start();

/* cek apakah sudah login */
if (!isset($_SESSION['login'])) {

    echo "
    <script>
        alert('Silakan login terlebih dahulu!');
        window.location='login.php';
    </script>
    ";
    exit;
}
include "koneksi.php";

/* ambil data dari form */
$id         = $_POST['eid_buku'];
$kode       = $_POST['ekode_buku'];
$judul      = $_POST['ejudul_buku'];
$pengarang  = $_POST['epengarang'];
$kategori   = $_POST['ekategori'];
$stok       = $_POST['estok'];

/* query update */
$update = mysqli_query(
    $conn,
    "UPDATE tbuku SET

kode_buku  = '$kode',
judul_buku = '$judul',
pengarang  = '$pengarang',
kategori   = '$kategori',
stok       = '$stok'

WHERE id_buku = '$id'
"
);

/* cek berhasil */
if ($update) {

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='koleksibuku.php';
    </script>
    ";
} else {

    echo "
    <script>
        alert('Data gagal diupdate');
        window.location='editkoleksi.php?id=$id';
    </script>
    ";
}
