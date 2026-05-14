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

if (isset($_POST['msimpan'])) {

    /* ambil kode buku */
    $kode = $_POST['mkode_buku'];

    /* cek kode buku */
    $cek = mysqli_query(
        $conn,
        "SELECT * FROM tbuku 
     WHERE kode_buku='$kode'"
    );

    /* jika kode sudah ada */
    if (mysqli_num_rows($cek) > 0) {

        echo "<script>
                alert('Kode buku sudah ada!');
                document.location.href='koleksibuku.php';
              </script>";
    } else {

        /* proses tambah */
        $tambah = mysqli_query(
            $conn,
            "INSERT INTO tbuku
        (kode_buku, judul_buku, pengarang, kategori, stok)

        VALUES
        ('$_POST[mkode_buku]',
         '$_POST[mjudul_buku]',
         '$_POST[mpengarang]',
         '$_POST[mkategori]',
         '$_POST[mjumlah_stok]')"
        );

        if ($tambah) {

            echo "<script>
                    alert('Data Buku berhasil ditambahkan!');
                    document.location.href='koleksibuku.php';
                  </script>";
        } else {

            echo "<script>
                    alert('Data Buku gagal ditambahkan!');
                    document.location.href='koleksibuku.php';
                  </script>";
        }
    }
}
