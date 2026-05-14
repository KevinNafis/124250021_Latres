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
if (isset($_POST['mkembalikan'])) {
    $id = $_POST['id_peminjaman'];
    /* ambil data peminjaman */
    $ambil = mysqli_query(
        $conn,
        "SELECT * FROM tpinjam WHERE id_peminjaman='$id'"
    );
    $data = mysqli_fetch_array($ambil);
    $judul = $data['judul_buku'];
    /* ubah status jadi dikembalikan */
    mysqli_query(
        $conn,
        "UPDATE tpinjam 
     SET status='Dikembalikan'
     WHERE id_peminjaman='$id'"
    );
    /* tambah stok buku */
    mysqli_query(
        $conn,
        "UPDATE tbuku
     SET stok = stok + 1
     WHERE judul_buku='$judul'"
    );
    echo "
    <script>
        alert('Buku berhasil dikembalikan');
        window.location='peminjaman.php';
    </script>
    ";
}
