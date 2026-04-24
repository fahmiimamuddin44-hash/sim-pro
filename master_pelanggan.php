<?php
session_start();
require_once 'config/database.php';

// ==========================================
// LOGIKA CRUD PELANGGAN
// ==========================================

// 1. Proses Tambah Data
if (isset($_POST['simpan_pelanggan'])) {
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    $level_member   = mysqli_real_escape_string($conn, $_POST['level_member']);

    $query = "INSERT INTO tbl_pelanggan (nama_pelanggan, no_hp, alamat, level_member) 
              VALUES ('$nama_pelanggan', '$no_hp', '$alamat', '$level_member')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Pelanggan berhasil ditambahkan!'); window.location='master_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data!'); window.location='master_pelanggan.php';</script>";
    }
}

// 2. Proses Ubah Data (Edit)
if (isset($_POST['ubah_pelanggan'])) {
    $id_pelanggan   = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    $level_member   = mysqli_real_escape_string($conn, $_POST['level_member']);

    $query = "UPDATE tbl_pelanggan SET 
                nama_pelanggan = '$nama_pelanggan', 
                no_hp = '$no_hp', 
                alamat = '$alamat', 
                level_member = '$level_member' 
              WHERE id_pelanggan = '$id_pelanggan'";
              
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Pelanggan berhasil diubah!'); window.location='master_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!'); window.location='master_pelanggan.php';</script>";
    }
}

// 3. Proses Hapus Data
if (isset($_POST['hapus_pelanggan'])) {
    $id_pelanggan = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $query = "DELETE FROM tbl_pelanggan WHERE id_pelanggan = '$id_pelanggan'";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Pelanggan berhasil dihapus!'); window.location='master_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='master_pelanggan.php';</script>";
    }
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Master Pelanggan / Agen</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-info card-outline">
              <div class="card-header">
                <h5 class="card-title m-0">Daftar Pelanggan</h5>
                <button type="button" class="btn btn-info btn-sm float-right" data-toggle="modal" data-target="#modalTambah">
                  <i class="fas fa-plus"></i> Tambah Pelanggan
                </button>
              </div>
              
              <div class="card-body">
                <table id="tabelPelanggan" class="table table-bordered table-striped table-hover">
                  <thead class="bg-light">
                    <tr>
                      <th width="5%">No</th>
                      <th>Nama Pelanggan</th>
                      <th>No. HP</th>
                      <th>Level Member</th>
                      <th>Alamat</th>
                      <th width="10%" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    $result = mysqli_query($conn, "SELECT * FROM tbl_pelanggan ORDER BY id_pelanggan DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Warna label berdasarkan level
                        $badge = "badge-secondary";
                        if($row['level_member'] == 'Distributor') $badge = "badge-danger";
                        if($row['level_member'] == 'Agen') $badge = "badge-success";
                        if($row['level_member'] == 'Reseller') $badge = "badge-primary";
                    ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><b><?= $row['nama_pelanggan']; ?></b></td>
                      <td><?= $row['no_hp']; ?></td>
                      <td><span class="badge <?= $badge; ?>"><?= $row['level_member']; ?></span></td>
                      <td><?= $row['alamat']; ?></td>
                      <td class="text-center">
                        <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modalEdit<?= $row['id_pelanggan']; ?>">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modalHapus<?= $row['id_pelanggan']; ?>">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $row['id_pelanggan']; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="" method="POST">
                            <div class="modal-header bg-warning">
                              <h4 class="modal-title">Edit Data Pelanggan</h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                              <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama_pelanggan" class="form-control" value="<?= $row['nama_pelanggan']; ?>" required>
                              </div>
                              <div class="form-group">
                                <label>No. HP (WhatsApp)</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp']; ?>" required>
                              </div>
                              <div class="form-group">
                                <label>Level Member</label>
                                <select name="level_member" class="form-control" required>
                                  <option value="Retail" <?= ($row['level_member'] == 'Retail') ? 'selected' : ''; ?>>Retail (Umum)</option>
                                  <option value="Reseller" <?= ($row['level_member'] == 'Reseller') ? 'selected' : ''; ?>>Reseller</option>
                                  <option value="Agen" <?= ($row['level_member'] == 'Agen') ? 'selected' : ''; ?>>Agen</option>
                                  <option value="Distributor" <?= ($row['level_member'] == 'Distributor') ? 'selected' : ''; ?>>Distributor</option>
                                </select>
                              </div>
                              <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3"><?= $row['alamat']; ?></textarea>
                              </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="ubah_pelanggan" class="btn btn-warning">Simpan Perubahan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    <div class="modal fade" id="modalHapus<?= $row['id_pelanggan']; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="" method="POST">
                            <div class="modal-header bg-danger text-white">
                              <h4 class="modal-title">Hapus Pelanggan</h4>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                              <p>Yakin ingin menghapus <b><?= $row['nama_pelanggan']; ?></b> dari daftar?</p>
                            </div>
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                              <button type="submit" name="hapus_pelanggan" class="btn btn-danger">Ya, Hapus</button>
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
          <div class="modal-header bg-info text-white">
            <h4 class="modal-title">Tambah Pelanggan Baru</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Agen/Toko/Pribadi" required>
            </div>
            <div class="form-group">
              <label>No. HP (WhatsApp)</label>
              <input type="text" name="no_hp" class="form-control" placeholder="08123xxxx" required>
            </div>
            <div class="form-group">
              <label>Level Member</label>
              <select name="level_member" class="form-control" required>
                <option value="Retail">Retail (Umum)</option>
                <option value="Reseller">Reseller</option>
                <option value="Agen">Agen</option>
                <option value="Distributor">Distributor</option>
              </select>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat pengiriman..."></textarea>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            <button type="submit" name="simpan_pelanggan" class="btn btn-info">Simpan Pelanggan</button>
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
    $('#tabelPelanggan').DataTable({
      "paging": true, "lengthChange": true, "searching": true, "ordering": true, "info": true, "autoWidth": false, "responsive": true,
      "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>