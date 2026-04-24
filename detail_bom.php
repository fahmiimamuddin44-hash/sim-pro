<?php
session_start();
require_once 'config/database.php';

function formatSatuan($nilai, $satuan_asal) {
    // Jika satuannya bukan Gram, jangan dikonversi (misal: Pcs, Lembar, dll)
    if (strtolower($satuan_asal) !== 'gram') {
        return floatval($nilai) . " " . $satuan_asal;
    }

    // Jika nilai Gram mencapai 1000 atau lebih, konversi ke Kg
    if ($nilai >= 1000) {
        $hasil_konversi = $nilai / 1000;
        return floatval($hasil_konversi) . " Kg";
    }

    // Jika di bawah 1000, tetap tampilkan Gram
    return floatval($nilai) . " Gram";
}

// Pastikan ada parameter ID Produk di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='master_bom.php';</script>";
    exit;
}

$id_produk = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil info produk
$query_produk = mysqli_query($conn, "SELECT nama_barang, satuan FROM tbl_barang WHERE id_barang = '$id_produk'");
$data_produk = mysqli_fetch_assoc($query_produk);

// ==========================================
// LOGIKA CRUD DETAIL BOM
// ==========================================

// 1. Tambah Bahan Baku ke Resep
if (isset($_POST['tambah_bahan'])) {
    $id_bahan_baku  = mysqli_real_escape_string($conn, $_POST['id_bahan_baku']);
    $qty_dibutuhkan = mysqli_real_escape_string($conn, $_POST['qty_dibutuhkan']);

    // Cek apakah bahan sudah ada di resep ini (menghindari double input)
    $cek = mysqli_query($conn, "SELECT id_bom FROM tbl_bom WHERE id_barang_jadi = '$id_produk' AND id_bahan_baku = '$id_bahan_baku'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Bahan ini sudah ada di dalam resep!');</script>";
    } else {
        $query = "INSERT INTO tbl_bom (id_barang_jadi, id_bahan_baku, qty_dibutuhkan) 
                  VALUES ('$id_produk', '$id_bahan_baku', '$qty_dibutuhkan')";
        mysqli_query($conn, $query);
        echo "<script>window.location='detail_bom.php?id=$id_produk';</script>";
    }
}

// 2. Hapus Bahan Baku dari Resep
if (isset($_POST['hapus_bahan'])) {
    $id_bom = mysqli_real_escape_string($conn, $_POST['id_bom']);
    mysqli_query($conn, "DELETE FROM tbl_bom WHERE id_bom = '$id_bom'");
    echo "<script>window.location='detail_bom.php?id=$id_produk';</script>";
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Detail Resep Produksi</h1>
          </div>
          <div class="col-sm-6 text-right">
             <a href="master_bom.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          
          <div class="col-md-4">
            <div class="card card-warning card-outline">
              <div class="card-header">
                <h5 class="card-title m-0">Tambah Komposisi</h5>
              </div>
              <form action="" method="POST">
                <div class="card-body">
                  <div class="alert alert-info py-2">
                    Pembuatan <b>1 <?= $data_produk['satuan']; ?> <?= $data_produk['nama_barang']; ?></b> membutuhkan:
                  </div>

                  <div class="form-group">
                    <label>Pilih Bahan Baku / Kemasan</label>
                    <select name="id_bahan_baku" class="form-control" required>
                      <option value="">-- Pilih Bahan --</option>
                      <?php
                      // Ambil semua barang KECUALI Barang Jadi
                      $sql_bahan = mysqli_query($conn, "SELECT b.id_barang, b.nama_barang, b.satuan, k.nama_kategori 
                                                        FROM tbl_barang b 
                                                        JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                                                        WHERE k.nama_kategori != 'Barang Jadi' 
                                                        ORDER BY b.nama_barang ASC");
                      while ($b = mysqli_fetch_assoc($sql_bahan)) {
                          echo "<option value='{$b['id_barang']}'>{$b['nama_barang']} ({$b['satuan']})</option>";
                      }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Qty Dibutuhkan</label>
                    <input type="number" step="0.01" name="qty_dibutuhkan" class="form-control" placeholder="Contoh: 0.5 atau 1" required>
                    <small class="text-muted">*Gunakan titik (.) untuk desimal.</small>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" name="tambah_bahan" class="btn btn-warning btn-block">
                    <i class="fas fa-plus"></i> Tambahkan ke Resep
                  </button>
                </div>
              </form>
            </div>
          </div>

          <div class="col-md-8">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Resep: <?= $data_produk['nama_barang']; ?></h3>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th style="width: 10px">No</th>
                      <th>Bahan / Kemasan</th>
                      <th>Kategori</th>
                      <th class="text-center">Qty Dipakai</th>
                      <th style="width: 40px">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    $sql_bom = "SELECT bom.id_bom, bom.qty_dibutuhkan, b.nama_barang, b.satuan, k.nama_kategori 
                                FROM tbl_bom bom
                                JOIN tbl_barang b ON bom.id_bahan_baku = b.id_barang
                                JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
                                WHERE bom.id_barang_jadi = '$id_produk'";
                    $res_bom = mysqli_query($conn, $sql_bom);
                    
                    if (mysqli_num_rows($res_bom) > 0) {
                        while ($row_bom = mysqli_fetch_assoc($res_bom)) {
                    ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><b><?= $row_bom['nama_barang']; ?></b></td>
                      <td><span class="badge badge-info"><?= $row_bom['nama_kategori']; ?></span></td>
                                            
                      <td class="text-center">
                        <b><?= formatSatuan($row_bom['qty_dibutuhkan'], $row_bom['satuan']); ?></b>
                    </td>
                      

                      <td>
                        <form action="" method="POST" style="margin:0;">
                          <input type="hidden" name="id_bom" value="<?= $row_bom['id_bom']; ?>">
                          <button type="submit" name="hapus_bahan" class="btn btn-danger btn-sm" onclick="return confirm('Hapus bahan ini dari resep?');">
                            <i class="fas fa-times"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-danger'><i>Resep belum disetting. Silakan tambah komposisi di panel kiri.</i></td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

<?php include 'views/layout/footer.php'; ?>