<?Php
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- css -->
    <style>
        body {
            background-color: lightblue;
        }
    </style>
    <!-- akhir css -->
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="koleksibuku.php">Pustaka Digital</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="koleksibuku.php">Koleksi Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="peminjaman.php">Peminjaman</a>
                    </li>
                </ul>
                <a href="logout.php" class="btn btn-outline-danger btn-light ms-auto">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar</a>
            </div>
        </div>
    </nav>
    <!-- Akhir Navbar -->
    <!-- Container -->
    <div class="container mt-5 ">
        <div class="row">
            <div class="col-md-12">
                <h1 style="text-align: center;">Database Peminjaman</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-end">
                <a href="catatpeminjaman.php" type="button">
                    <button class="btn btn-secondary mb-3" name="catat">
                        + Catat Peminjaman
                    </button>
                </a>
            </div>
        </div>

        <!-- table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Peminjaman</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <?php
                $no = 1;
                $tampil = mysqli_query($conn, "SELECT * FROM tpinjam");
                while ($data = mysqli_fetch_array($tampil)) :
                ?>
                    <tbody>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['kode_peminjaman'] ?></td>
                            <td><?= $data['nama_peminjam'] ?></td>
                            <td><?= $data['judul_buku'] ?></td>
                            <td><?= $data['tanggal_pinjam'] ?></td>
                            <td><?= $data['tanggal_kembali'] ?></td>
                            <td>
                                <?php
                                if ($data['status'] == "Dipinjam") {
                                    echo '<span>
                                    Dipinjam
                                    </span>';
                                } else {
                                    echo '<span>
                                    Dikembalikan
                                    </span>';
                                }
                                ?>
                            </td>
                            <td>

                                <?php if ($data['status'] == "Dipinjam") : ?>

                                    <button
                                        type="button"
                                        class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalKembali<?= $data['id_peminjaman'] ?>">
                                        Kembalikan
                                    </button>

                                <?php else : ?>

                                    <button
                                        class="btn btn-success btn-sm"
                                        disabled>
                                        Selesai
                                    </button>

                                <?php endif; ?>

                            </td>
                        </tr>
                        <!-- Modal Kembalikan -->
                        <div class="modal fade" id="modalKembali<?= $data['id_peminjaman'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Anda yakin ingin mengembalikan buku ini?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="proses_kembalikan.php">
                                        <div class="modal-body">
                                            <input
                                                type="hidden"
                                                name="id_peminjaman"
                                                value="<?= $data['id_peminjaman'] ?>">
                                            <h5 style="color: red;">
                                                Apakah buku
                                                <strong><?= $data['kode_peminjaman'] ?></strong>
                                                <strong><?= $data['judul_buku'] ?></strong>
                                                ingin dikembalikan?
                                            </h5>
                                        </div>

                                        <div class="modal-footer">
                                            <button
                                                type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                class="btn btn-success"
                                                name="mkembalikan">
                                                Ya, Kembalikan
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                        <!-- Akhir Modal -->
                    </tbody>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>

</html>