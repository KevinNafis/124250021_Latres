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
            <a class="nav-link active" href="koleksibuku.php">Koleksi Buku</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="peminjaman.php">Peminjaman</a>
          </li>
        </ul>
        <a href="logout.php" class="btn btn-outline-danger ms-auto btn-light">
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
        <h1 style="text-align: center;">Koleksi Buku</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 text-end">
        <button
          class="btn btn-secondary mb-3"
          data-bs-toggle="modal"
          data-bs-target="#modalTambahBuku">
          + Tambah Koleksi
        </button>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="modalTambahBuku" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <!-- Header -->
            <div class="modal-header">
              <h5 class="modal-title">Tambah Koleksi Buku</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!-- Body -->
            <form method="POST" action="proses_tambah.php">
              <div class="modal-body">
                <div class="row">
                  <div class="col-lg-6" style="text-align: left;">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" class="form-control" name="mkode_buku" required>
                  </div>
                  <div class="col-lg-6" style="text-align: left;">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="text" class="form-control" name="mjumlah_stok" required>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-12 mt-1" style="text-align: left;">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" class="form-control" name="mjudul_buku" required>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-12 mt-1" style="text-align: left;">
                    <label class="form-label">Pengarang</label>
                    <input type="text" class="form-control" name="mpengarang" required>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-12 mt-1" style="text-align: left;">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="mkategori" required>
                      <option selected disabled value="">Pilih Kategori</option>
                      <option value="Teknologi">Teknologi</option>
                      <option value="Fiksi">Fiksi</option>
                      <option value="Sains">Sains</option>
                      <option value="Sejarah">Sejarah</option>
                    </select>
                  </div>
                </div>
              </div>
              <!-- close modals -->
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  Kembali
                </button>
                <button type="submit" class="btn btn-primary" name="msimpan">
                  Tambah
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- akhir modal -->
    </div>

    <!-- table -->
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Kode Buku</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <?php
        $no = 1;
        $tampil = mysqli_query($conn, "SELECT * FROM tbuku");
        while ($data = mysqli_fetch_array($tampil)) :
        ?>
          <tbody>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $data['kode_buku'] ?></td>
              <td><?= $data['judul_buku'] ?></td>
              <td><?= $data['pengarang'] ?></td>
              <td><?= $data['kategori'] ?></td>
              <td><?= $data['stok'] ?></td>
              <td>
                <?php
                if ($data['stok'] == 0) {
                  echo '<span>
                      Habis
                    </span>';
                } elseif ($data['stok'] <= 5) {
                  echo '<span>
                      Menipis
                    </span>';
                } else {
                  echo '<span>
                      Tersedia
                    </span>';
                }
                ?>
              </td>

              <td>
                <a href="editkoleksi.php?id=<?= $data['id_buku'] ?>" type="button" class="btn btn-success btn-sm">Edit</a>
                <button
                  type="button"
                  class="btn btn-warning btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalHapus<?= $data['id_buku'] ?>">

                  Hapus

                </button>
              </td>
            </tr>
          </tbody>

          <!-- Modal hapus-->
          <div class="modal fade" id="modalHapus<?= $data['id_buku'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <!-- Header -->
                <div class="modal-header">
                  <h5 class="modal-title">Hapus Koleksi Buku</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Body -->
                <form method="POST" action="proses_hapus.php">
                  <div class="modal-body">
                    <h5 style="color:red;">Apakah Anda yakin ingin menghapus buku
                      <strong><?= $data['kode_buku'] ?></strong>
                      <strong><?= $data['judul_buku'] ?></strong>?
                    </h5>
                    <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?>">

                  </div>
                  <!-- close modals -->
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                      Kembali
                    </button>
                    <button type="submit" class="btn btn-danger" name="mhapus">
                      Hapus
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- akhir modal -->

        <?php endwhile; ?>
      </table>
    </div>
  </div>
</body>

</html>