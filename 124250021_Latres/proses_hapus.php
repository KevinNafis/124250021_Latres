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

if (isset($_POST['mhapus'])) {

    /* ambil id buku */
    $id = $_POST['id_buku'];

    /* query hapus */
    $hapus = mysqli_query(
        $conn,
        "DELETE FROM tbuku 
     WHERE id_buku='$id'"
    );

    /* cek berhasil */
    if ($hapus) {

        echo "
        <script>
            alert('Data berhasil dihapus');
            document.location='koleksibuku.php';
        </script>
        ";
    } else {

        echo "
        <script>
            alert('Data gagal dihapus');
            document.location='koleksibuku.php';
        </script>
        ";
    }
}
