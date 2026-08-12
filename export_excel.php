<?php
// panggil koneksi db dan cek login
require_once 'config/koneksi.php';
cek_login();

// header untuk download file sebagai excel (.xls)
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Inventaris_Barang_" . date('Ymd_His') . ".xls");

// get keyword pencarian dari parameter GET
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, trim($_GET['cari'])) : '';

// query buat ambil data barang
if (!empty($keyword)) {
    $query = "SELECT b.*, k.nama_kategori 
              FROM barang b 
              JOIN kategori k ON b.id_kategori = k.id_kategori 
              WHERE b.nama_barang LIKE '%$keyword%' 
                 OR b.kode_barang LIKE '%$keyword%' 
                 OR k.nama_kategori LIKE '%$keyword%' 
              ORDER BY b.kode_barang ASC";
} else {
    $query = "SELECT b.*, k.nama_kategori 
              FROM barang b 
              JOIN kategori k ON b.id_kategori = k.id_kategori 
              ORDER BY b.kode_barang ASC";
}

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>laporan inventaris barang</title>
</head>
<body>

    <h2>LAPORAN DATA INVENTARIS BARANG</h2>
    <p>Tanggal Unduh: <?php echo date('d-m-Y H:i:s'); ?></p>

    <table border="1">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Kondisi</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $total_stok = 0;
            while ($row = mysqli_fetch_assoc($result)) : 
                $total_stok += $row['jumlah'];
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td><?php echo $row['kode_barang']; ?></td>
                <td><?php echo $row['nama_barang']; ?></td>
                <td><?php echo $row['nama_kategori']; ?></td>
                <td align="right"><?php echo $row['jumlah']; ?></td>
                <td><?php echo $row['satuan']; ?></td>
                <td><?php echo $row['kondisi']; ?></td>
                <td align="center"><?php echo date('d-m-Y', strtotime($row['tanggal_masuk'])); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr style="font-weight: bold;">
                <td colspan="4" align="right">TOTAL STOK</td>
                <td align="right"><?php echo $total_stok; ?></td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

</body>
</html>








