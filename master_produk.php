<?php
session_start();
require_once 'config/database.php';

// Ambil ID Kategori khusus untuk "Barang Jadi"
$kat_query = mysqli_query($conn, "SELECT id_kategori FROM tbl_kategori WHERE nama_kategori = 'Barang Jadi' LIMIT 1");
$kat_data = mysqli_fetch_assoc($kat_query);
$id_kategori_produk = $kat_data['id_kategori'];

// ==========================================
// LOGIKA CRUD PRODUK & HARGA BERJENJANG
// ==========================================

// 1. Proses Tambah Data
if (isset($_POST['simpan_produk'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    
    // Data Harga
    $h_retail      = mysqli_real_escape_string($conn, $_POST['harga_retail']);
    $h_reseller    = mysqli_real_escape_string($conn, $_POST['harga_reseller']);
    $h_agen        = mysqli_real_escape_string($conn, $_POST['harga_agen']);
    $h_distributor = mysqli_real_escape_string($conn, $_POST['harga_distributor']);

    // Insert ke tbl_barang
    $query1 = "INSERT INTO tbl_barang (id_kategori, nama_barang, satuan, stok_min) 
               VALUES ('$id_kategori_produk', '$nama_barang', '$satuan', 0)";
    
    if(mysqli_query($conn, $query1)){
        // Ambil ID barang yang baru saja masuk
        $id_barang_baru = mysqli_insert_id($conn);
        
        // Insert ke tbl_produk_harga
        $query2 = "INSERT INTO tbl_produk_harga (id_barang, harga_retail, harga_reseller, harga_agen, harga_distributor) 
                   VALUES ('$id_barang_baru', '$h_retail', '$h_reseller', '$h_agen', '$h_distributor')";
        mysqli_query($conn, $query2);

        echo "<script>alert('Data Produk & Harga berhasil ditambahkan!'); window.location='master_produk.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data produk!'); window.location='master_produk.php';</script>";
    }
}

// 2. Proses Ubah Data (Edit)
if (isset($_POST['ubah_produk'])) {
    $id_barang   = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    
    // Data Harga
    $h_retail      = mysqli_real_escape_string($conn, $_POST['harga_retail']);
    $h_reseller    = mysqli_real_escape_string($conn, $_POST['harga_reseller']);
    $h_agen        = mysqli_real_escape_string($conn, $_POST['harga_agen']);
    $h_distributor = mysqli_real_escape_string($conn, $_POST['harga_distributor']);

    // Update tbl_barang
    mysqli_query($conn, "UPDATE tbl_barang SET nama_barang = '$nama_barang', satuan = '$satuan' WHERE id_barang = '$id_barang'");
    
    // Update tbl_produk_harga
    mysqli_query($conn, "UPDATE tbl_produk_harga SET 
                            harga_retail = '$h_retail', 
                            harga_reseller = '$h_reseller', 
                            harga_agen = '$h_agen', 
                            harga_distributor = '$h_distributor' 
                         WHERE id_barang = '$id_barang'");
              
    echo "<script>alert('Data Produk & Harga berhasil diubah!'); window.location='master_produk.php';</script>";
}

// 3. Proses Hapus Data
if (isset($_POST['hapus_produk'])) {
    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    // Cukup hapus di tbl_barang, data di tbl_produk_harga otomatis terhapus karena ada relasi ON DELETE CASCADE di database
    $query = "DELETE FROM tbl_barang WHERE id_barang = '$id_barang'";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Produk berhasil dihapus!'); window.location='master_produk.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='master_produk.php';</script>";
    }
}

// ==========================================
// TAMPILAN ANTARMUKA (VIEW)
// ==========================================

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Master Produk & Harga</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-success card-outline">
              <div class="card-header">
                <h5 class="card-title m-0">Daftar Barang Jadi</h5>
                <button type="button" class="btn btn-success btn-sm float-right" data-toggle="modal" data-target="#modalTambah">
                  <i class="fas fa-plus"></i> Tambah Produk
                </button>
              </div>
              
              <div class="card-body">
                <table id="tabelProduk" class="table table-bordered table-striped table-hover text-sm">
                  <thead class="bg-light">
                    <tr>
                      <th width="5%">No</th>
                      <th>Nama Produk</th>
                      <th>Satuan</th>
                      <th class="text-right">Harga Retail</th>
                      <th class="text-right">Harga Reseller</th>
                      <th class="text-right">Harga Agen</th>
                      <th class="text-right">Harga Dist.</th>
                      <th width="10%" class="text-center"><i class="fas fa-cog"></i> Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    // JOIN 3 Tabel sekaligus
                    $sql = "SELECT b.id_barang, b.nama_barang, b.satuan, 
                                   h.harga_retail, h.harga_reseller, h.harga_agen, h.harga_distributor 
                            FROM tbl_barang b 
                            JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                            LEFT JOIN tbl_produk_harga h ON b.id_barang = h.id_barang
                            WHERE k.nama_kategori = 'Barang Jadi' 
                            ORDER BY b.id_barang DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><b><?= $row['nama_barang']; ?></b></td>
                      <td><?= $row['satuan']; ?></td>
                      <td class="text-right">Rp <?= number_format($row['harga_retail'],0,',','.'); ?></td>
                      <td class="text-right text-info">Rp <?= number_format($row['harga_reseller'],0,',','.'); ?></td>
                      <td class="text-right text-success">Rp <?= number_format($row['harga_agen'],0,',','.'); ?></td>
                      <td class="text-right text-danger">Rp <?= number_format($row['harga_distributor'],0,',','.'); ?></td>
                      <td class="text-center">
                        <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modalEdit<?= $row['id_barang']; ?>">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modalHapus<?= $row['id_barang']; ?>">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $row['id_barang']; ?>">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <form action="" method="POST">
                            <div class="modal-header bg-warning">
                              <h4 class="modal-title">Edit Produk & Harga</h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                              
                              <div class="row">
                                <div class="col-md-8">
                                  <div class="form-group">
                                    <label>Nama Produk Jadi</label>
                                    <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang']; ?>" required>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label>Satuan (Pcs/Ball)</label>
                                    <input type="text" name="satuan" class="form-control" value="<?= $row['satuan']; ?>" required>
                                  </div>
                                </div>
                              </div>

                              <hr>
                              <h5 class="text-center mb-3"><b>SETTING HARGA BERJENJANG</b></h5>
                              <div class="row">
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label>Harga Retail</label>
                                    <input type="number" name="harga_retail" class="form-control" value="<?= $row['harga_retail']; ?>" required>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="text-info">Harga Reseller</label>
                                    <input type="number" name="harga_reseller" class="form-control" value="<?= $row['harga_reseller']; ?>" required>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="text-success">Harga Agen</label>
                                    <input type="number" name="harga_agen" class="form-control" value="<?= $row['harga_agen']; ?>" required>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label class="text-danger">Harga Distributor</label>
                                    <input type="number" name="harga_distributor" class="form-control" value="<?= $row['harga_distributor']; ?>" required>
                                  </div>
                                </div>
                              </div>

                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="ubah_produk" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    <div class="modal fade" id="modalHapus<?= $row['id_barang']; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="" method="POST">
                            <div class="modal-header bg-danger text-white">
                              <h4 class="modal-title">Konfirmasi Hapus</h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                              <p>Hapus produk <b><?= $row['nama_barang']; ?></b>?</p>
                              <p class="text-danger"><small>*Data harga yang berelasi juga akan ikut terhapus.</small></p>
                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="hapus_produk" class="btn btn-danger">Ya, Hapus</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header bg-success text-white">
            <h4 class="modal-title">Tambah Produk & Harga</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            
            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label>Nama Produk Jadi</label>
                  <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Basreng Pedas Daun Jeruk 500gr" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Satuan</label>
                  <input type="text" name="satuan" class="form-control" placeholder="Contoh: Pcs, Ball" required>
                </div>
              </div>
            </div>

            <hr>
            <h5 class="text-center mb-3"><b>SETTING HARGA BERJENJANG</b></h5>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Harga Retail</label>
                  <input type="number" name="harga_retail" class="form-control" placeholder="0" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label class="text-info">Harga Reseller</label>
                  <input type="number" name="harga_reseller" class="form-control" placeholder="0" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label class="text-success">Harga Agen</label>
                  <input type="number" name="harga_agen" class="form-control" placeholder="0" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label class="text-danger">Harga Distributor</label>
                  <input type="number" name="harga_distributor" class="form-control" placeholder="0" required>
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            <button type="submit" name="simpan_produk" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php include 'views/layout/footer.php'; ?>

<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script>
  $(function () {
    $('#tabelProduk').DataTable({
      "paging": true, "lengthChange": true, "searching": true, "ordering": true, "info": true, "autoWidth": false, "responsive": true,
      "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>