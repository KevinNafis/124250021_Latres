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
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Peminjaman</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: lightblue;
        }

        .wrapper-form {
            min-height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-form {
            width: 700px;
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .btn-kembali {
            background-color: #6c757d;
            color: white;
            width: 120px;
        }

        .btn-simpan {
            background-color: #4c6ef5;
            color: white;
            width: 120px;
        }

        .btn-kembali:hover {
            background-color: #5c636a;
            color: white;
        }

        .btn-simpan:hover {
            background-color: #3b5bdb;
            color: white;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="koleksibuku.php">
                Pustaka Digital
            </a>
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-items">
                        <a class="nav-link text-white" href="koleksibuku.php">
                            Koleksi Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="peminjaman.php">
                            Peminjaman
                        </a>
                    </li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger btn-light ms-auto">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </a>
            </div>
        </div>
    </nav>
    <!-- Form -->
    <div class="wrapper-form">
        <div class="card-form">
            <h2 class="form-title">
                Form Data Peminjaman
            </h2>
            <form method="POST" action="proses_catat.php">
                <div class="mb-3">
                    <label class="form-label">Kode Peminjaman</label>
                    <input
                        type="text"
                        class="form-control"
                        name="ckode_peminjaman"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Peminjam</label>
                    <input
                        type="text"
                        class="form-control"
                        name="cnama_peminjam"
                        required>
                </div>
                <div class="row">
                    <div class="col-lg-12 mt-1 mb-3" style="text-align: left;">
                        <label class="form-label">Pilih Buku</label>
                        <select class="form-select" name="cjudul_buku" required>
                            <option value="" selected disabled>
                                Pilih Buku Tersedia
                            </option>
                            <?php
                            $ambilbuku = mysqli_query(
                                $conn,
                                "SELECT * FROM tbuku WHERE stok > 0"
                            );
                            while ($buku = mysqli_fetch_array($ambilbuku)) :
                            ?>
                                <option value="<?= $buku['judul_buku'] ?>">
                                    <?= $buku['judul_buku'] ?>
                                    - Stok: <?= $buku['stok'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" class="form-control" name="ctanggal_pinjam" required>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" class="form-control" name="ctanggal_kembali" required>
                    </div>
                </div>

                <div class="text-center mt-2">
                    <a href="peminjaman.php" type="button" class="btn btn-kembali me-2">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-simpan" name="csimpan">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>