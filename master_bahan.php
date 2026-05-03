<?php
// Mulai session dan koneksi database
session_start();
require_once 'config/database.php';

// ==========================================
// LOGIKA CRUD (CREATE, UPDATE, DELETE)
// ==========================================

// 1. Proses Tambah Data
if (isset($_POST['simpan_bahan'])) {
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    $stok_min    = mysqli_real_escape_string($conn, $_POST['stok_min']);

    $query = "INSERT INTO tbl_barang (id_kategori, nama_barang, satuan, stok_min) 
              VALUES ('$id_kategori', '$nama_barang', '$satuan', '$stok_min')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Bahan Baku berhasil ditambahkan!'); window.location='master_bahan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data!'); window.location='master_bahan.php';</script>";
    }
}

// 2. Proses Ubah Data (Edit)
if (isset($_POST['ubah_bahan'])) {
    $id_barang   = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    $stok_min    = mysqli_real_escape_string($conn, $_POST['stok_min']);

    $query = "UPDATE tbl_barang SET 
                id_kategori = '$id_kategori', 
                nama_barang = '$nama_barang', 
                satuan = '$satuan', 
                stok_min = '$stok_min' 
              WHERE id_barang = '$id_barang'";
              
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Bahan Baku berhasil diubah!'); window.location='master_bahan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!'); window.location='master_bahan.php';</script>";
    }
}

// 3. Proses Hapus Data
if (isset($_POST['hapus_bahan'])) {
    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $query = "DELETE FROM tbl_barang WHERE id_barang = '$id_barang'";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Bahan Baku berhasil dihapus!'); window.location='master_bahan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='master_bahan.php';</script>";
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
            <h1 class="m-0">Master Bahan Baku & Kemasan</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h5 class="card-title m-0">Daftar Bahan</h5>
                <button type="button" class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#modalTambah">
                  <i class="fas fa-plus"></i> Tambah Bahan
                </button>
              </div>
              
              <div class="card-body">
                <table id="tabelBahan" class="table table-bordered table-striped table-hover">
                  <thead class="bg-light">
                    <tr>
                      <th width="5%">No</th>
                      <th>Kategori</th>
                      <th>Nama Bahan</th>
                      <th>Satuan</th>
                      <th>Min. Stok</th>
                      <th width="15%" class="text-center"><i class="fas fa-cog"></i> Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    // Tampilkan semua barang KECUALI 'Barang Jadi' (Karena barang jadi ada di halaman berbeda)
                    $sql = "SELECT b.*, k.nama_kategori 
                            FROM tbl_barang b 
                            JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                            WHERE k.nama_kategori != 'Barang Jadi' 
                            ORDER BY b.id_barang DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><span class="badge badge-info"><?= $row['nama_kategori']; ?></span></td>
                      <td><?= $row['nama_barang']; ?></td>
                      <td><?= $row['satuan']; ?></td>
                      <td><span class="text-danger"><b><?= $row['stok_min']; ?> <?= $row['satuan']; ?></b></span></td>
                      <td class="text-center">
                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit<?= $row['id_barang']; ?>">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalHapus<?= $row['id_barang']; ?>">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $row['id_barang']; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="" method="POST">
                            <div class="modal-header bg-warning">
                              <h4 class="modal-title">Edit Bahan Baku</h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                              
                              <div class="form-group">
                                <label>Kategori Bahan</label>
                                <select name="id_kategori" class="form-control" required>
                                  <?php
                                  $kat_sql = mysqli_query($conn, "SELECT * FROM tbl_kategori WHERE nama_kategori != 'Barang Jadi'");
                                  while ($k = mysqli_fetch_assoc($kat_sql)) {
                                      $selected = ($k['id_kategori'] == $row['id_kategori']) ? "selected" : "";
                                      echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
                                  }
                                  ?>
                                </select>
                              </div>

                              <div class="form-group">
                                <label>Nama Bahan / Kemasan</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang']; ?>" required>
                              </div>

                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label>Satuan (Kg/Pcs/Ball)</label>
                                    <input type="text" name="satuan" class="form-control" value="<?= $row['satuan']; ?>" required>
                                  </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label>Batas Minimal Stok</label>
                                    <input type="number" name="stok_min" class="form-control" value="<?= $row['stok_min']; ?>" required>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="ubah_bahan" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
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
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                              <p>Apakah Anda yakin ingin menghapus <b><?= $row['nama_barang']; ?></b>?</p>
                              <p class="text-danger"><small>*Data yang dihapus tidak dapat dikembalikan.</small></p>
                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="hapus_bahan" class="btn btn-danger">Ya, Hapus Data</button>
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
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header bg-primary text-white">
            <h4 class="modal-title">Tambah Bahan / Kemasan</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true" class="text-white">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            
            <div class="form-group">
              <label>Kategori Bahan</label>
              <select name="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                $kat_sql = mysqli_query($conn, "SELECT * FROM tbl_kategori WHERE nama_kategori != 'Barang Jadi'");
                while ($k = mysqli_fetch_assoc($kat_sql)) {
                    echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label>Nama Bahan / Kemasan</label>
              <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Tepung Tapioka, Plastik Pouch" required>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Satuan</label>
                  <input type="text" name="satuan" class="form-control" placeholder="Contoh: Kg, Pcs, Lembar" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Batas Minimal Stok</label>
                  <input type="number" name="stok_min" class="form-control" placeholder="Contoh: 10" required>
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            <button type="submit" name="simpan_bahan" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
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
    // Inisialisasi DataTables
    $('#tabelBahan').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
      "language": {
        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" // Mengubah teks ke Bahasa Indonesia
      }
    });
  });
</script>