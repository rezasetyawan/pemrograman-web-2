<?php
// panggil koneksi db dan cek login
require_once 'config/koneksi.php';
cek_login();

// limit data per halaman
$limit = 5;

// halaman dan offset
$halaman = isset($_GET['halaman']) ? max(1, intval($_GET['halaman'])) : 1;
$offset = ($halaman - 1) * $limit;

// get keyword pencarian
$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';

if (!empty($keyword)) {
    $search_param = "%{$keyword}%";

    // query total data dengan pencarian
    $query_count = "SELECT COUNT(*) as total FROM barang b 
                    JOIN kategori k ON b.id_kategori = k.id_kategori 
                    WHERE b.nama_barang LIKE ? OR b.kode_barang LIKE ? OR k.nama_kategori LIKE ?";
    $stmt_count = mysqli_prepare($koneksi, $query_count);
    mysqli_stmt_bind_param($stmt_count, "sss", $search_param, $search_param, $search_param);
    mysqli_stmt_execute($stmt_count);
    $res_count = mysqli_stmt_get_result($stmt_count);
    $total_data = mysqli_fetch_assoc($res_count)['total'];
    mysqli_stmt_close($stmt_count);

    // query data barang dan kategori dengan pencarian
    $query = "SELECT b.*, k.nama_kategori 
              FROM barang b 
              JOIN kategori k ON b.id_kategori = k.id_kategori 
              WHERE b.nama_barang LIKE ? OR b.kode_barang LIKE ? OR k.nama_kategori LIKE ? 
              ORDER BY b.id_barang DESC 
              LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssii", $search_param, $search_param, $search_param, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result_barang = mysqli_stmt_get_result($stmt);
} else {
    // query total data tanpa pencarian
    $res_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
    $total_data = mysqli_fetch_assoc($res_count)['total'];

    // query data barang dan kategori tanpa pencarian
    $query = "SELECT b.*, k.nama_kategori 
              FROM barang b 
              JOIN kategori k ON b.id_kategori = k.id_kategori 
              ORDER BY b.id_barang DESC 
              LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result_barang = mysqli_stmt_get_result($stmt);
}

// hitung total halaman
$total_halaman = ceil($total_data / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Sistem Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Aplikasi Inventaris</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Data Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kategori.php">Data Kategori</a>
        </li>
      </ul>
      <div class="d-flex align-items-center text-white">
        <span class="me-3">User: <?= e($_SESSION['nama_lengkap']); ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin logout?')">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container my-4">

    <h3>Data Inventaris Barang</h3>
    <hr>

    <?php if (isset($_SESSION['pesan_sukses'])): ?>
        <div class="alert alert-success py-2">
            <?= e($_SESSION['pesan_sukses']); ?>
        </div>
        <?php unset($_SESSION['pesan_sukses']); ?>
    <?php endif; ?>

    <div class="row mb-3">
        <div class="col-md-7 mb-2">
            <a href="barang_tambah.php" class="btn btn-primary btn-sm">+ Tambah Barang</a>
            <a href="export_pdf.php<?= !empty($keyword) ? '?cari='.urlencode($keyword) : ''; ?>" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
            <a href="export_excel.php<?= !empty($keyword) ? '?cari='.urlencode($keyword) : ''; ?>" target="_blank" class="btn btn-success btn-sm">Export Excel</a>
        </div>
        <div class="col-md-5">
            <form action="index.php" method="GET" class="input-group input-group-sm">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama/kode barang..." value="<?= e($keyword); ?>">
                <button type="submit" class="btn btn-dark">Cari</button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th class="text-center" width="50">No</th>
                <th class="text-center" width="80">Foto</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="text-center">Jumlah</th>
                <th>Kondisi</th>
                <th>Tanggal Masuk</th>
                <th class="text-center" width="130">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = $offset + 1;
            if (mysqli_num_rows($result_barang) > 0):
                while ($row = mysqli_fetch_assoc($result_barang)): 
                    $foto_path = (!empty($row['foto']) && file_exists('uploads/' . $row['foto'])) 
                                ? 'uploads/' . $row['foto'] 
                                : 'https://via.placeholder.com/80?text=No+Img';
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center">
                    <img src="<?= e($foto_path); ?>" alt="Foto" width="50" height="50" style="object-fit: cover;">
                </td>
                <td><?= e($row['kode_barang']); ?></td>
                <td><?= e($row['nama_barang']); ?></td>
                <td><?= e($row['nama_kategori']); ?></td>
                <td class="text-center"><?= e($row['jumlah']); ?> <?= e($row['satuan']); ?></td>
                <td><?= e($row['kondisi']); ?></td>
                <td><?= e($row['tanggal_masuk']); ?></td>
                <td class="text-center">
                    <a href="barang_edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="barang_hapus.php?id=<?= $row['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php 
                endwhile;
            else: 
            ?>
            <tr>
                <td colspan="9" class="text-center">Data tidak ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <?php if ($total_halaman > 1): ?>
    <div class="d-flex justify-content-between align-items-center">
        <small class="text-muted">Halaman <?= $halaman; ?> dari <?= $total_halaman; ?></small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="index.php?halaman=<?= $halaman - 1; ?><?= !empty($keyword) ? '&cari='.urlencode($keyword) : ''; ?>">Sebelumnya</a>
            </li>
            <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">
                    <a class="page-link" href="index.php?halaman=<?= $i; ?><?= !empty($keyword) ? '&cari='.urlencode($keyword) : ''; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                <a class="page-link" href="index.php?halaman=<?= $halaman + 1; ?><?= !empty($keyword) ? '&cari='.urlencode($keyword) : ''; ?>">Selanjutnya</a>
            </li>
        </ul>
    </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></script>
</body>
</html>
