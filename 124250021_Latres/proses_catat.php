<?php
session_start();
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

if (isset($_POST['csimpan'])) {

    /* ambil data form */
    $kode_pinjam      = $_POST['ckode_peminjaman'];
    $nama_peminjam    = $_POST['cnama_peminjam'];
    $judul_buku       = $_POST['cjudul_buku'];
    $tanggal_pinjam   = $_POST['ctanggal_pinjam'];
    $tanggal_kembali  = $_POST['ctanggal_kembali'];

    /* cek kode peminjaman */
    $cek = mysqli_query(
        $conn,
        "SELECT * FROM tpinjam WHERE kode_peminjaman='$kode_pinjam'"
    );

    /* jika kode sudah ada */
    if (mysqli_num_rows($cek) > 0) {

        echo "
        <script>
            alert('Kode peminjaman sudah ada!');
            document.location='catatpeminjaman.php';
        </script>
        ";
    } else {
        /* status default */
        $status = "Dipinjam";
        /* simpan data */
        $simpan = mysqli_query(
            $conn,
            "INSERT INTO tpinjam
        (kode_peminjaman,
         nama_peminjam,
         judul_buku,
         tanggal_pinjam,
         tanggal_kembali,
         status)

        VALUES
        ('$kode_pinjam',
         '$nama_peminjam',
         '$judul_buku',
         '$tanggal_pinjam',
         '$tanggal_kembali',
         '$status')"
        );


        /* cek berhasil */
        if ($simpan) {
            /* kurangi stok */
            mysqli_query(
                $conn,
                "UPDATE tbuku
         SET stok = stok - 1
         WHERE judul_buku='$judul_buku'"
            );
            echo "
            <script>
                alert('Peminjaman berhasil dibuat');
                document.location='peminjaman.php';
            </script>
            ";
        } else {
            echo "
            <script>
                alert('Peminjaman gagal dibuat');
                document.location='catatpeminjaman.php';
            </script>
            ";
        }
    }
}
