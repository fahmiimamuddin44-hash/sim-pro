<?php
session_start();
require_once 'config/database.php';

// --- LOGIKA CRUD ---
if (isset($_POST['simpan'])) {
    $nama_supplier = mysqli_real_escape_string($conn, $_POST['nama_supplier']);
    $no_telepon    = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);

    $sql = "INSERT INTO tbl_supplier (nama_supplier, no_telepon, alamat) VALUES ('$nama_supplier', '$no_telepon', '$alamat')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Data Supplier berhasil ditambahkan!'); window.location='supplier.php';</script>";
}

if (isset($_POST['hapus'])) {
    $id_supplier = mysqli_real_escape_string($conn, $_POST['id_supplier']);
    // Pastikan supplier belum dipakai di transaksi PO sebelum dihapus
    try {
        mysqli_query($conn, "DELETE FROM tbl_supplier WHERE id_supplier = '$id_supplier'");
        echo "<script>alert('Data Supplier berhasil dihapus!'); window.location='supplier.php';</script>";
    } catch (mysqli_sql_exception $e) {
        echo "<script>alert('Gagal! Supplier ini sudah memiliki riwayat PO.'); window.location='supplier.php';</script>";
    }
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Master Data Supplier</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header"><h3 class="card-title">Tambah Supplier</h3></div>
                        <form action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Supplier</label>
                                    <input type="text" name="nama_supplier" class="form-control" placeholder="Contoh: PT. Tepung Jaya" required>
                                </div>
                                <div class="form-group">
                                    <label>No. Telepon / WA</label>
                                    <input type="text" name="no_telepon" class="form-control" placeholder="Contoh: 08123456789">
                                </div>
                                <div class="form-group">
                                    <label>Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat supplier..."></textarea>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" name="simpan" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-outline card-primary">
                        <div class="card-body">
                            <table id="tabelSupplier" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Supplier</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sql = "SELECT * FROM tbl_supplier ORDER BY id_supplier DESC";
                                    $res = mysqli_query($conn, $sql);
                                    while($row = mysqli_fetch_assoc($res)) {
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><b><?= $row['nama_supplier']; ?></b></td>
                                        <td><?= $row['no_telepon']; ?></td>
                                        <td><?= $row['alamat']; ?></td>
                                        <td class="text-center">
                                            <form action="" method="POST" onsubmit="return confirm('Yakin ingin menghapus supplier ini?');">
                                                <input type="hidden" name="id_supplier" value="<?= $row['id_supplier']; ?>">
                                                <button type="submit" name="hapus" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>

<script>
  $(function () {
    $("#tabelSupplier").DataTable({
        "responsive": true, "autoWidth": false,
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>