<?php
session_start();
require_once 'config/database.php';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Setting BOM (Resep Produksi)</h1>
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
                <h5 class="card-title m-0">Pilih Produk Untuk Disetting Resepnya</h5>
              </div>
              
              <div class="card-body">
                <table id="tabelBOM" class="table table-bordered table-striped table-hover">
                  <thead class="bg-light">
                    <tr>
                      <th width="5%">No</th>
                      <th>Nama Produk Jadi</th>
                      <th>Satuan Produk</th>
                      <th class="text-center">Jumlah Komposisi Bahan</th>
                      <th width="15%" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    // Ambil data produk jadi dan hitung berapa bahan yang sudah direlasikan di tbl_bom
                    $sql = "SELECT b.id_barang, b.nama_barang, b.satuan, 
                                   (SELECT COUNT(*) FROM tbl_bom WHERE id_barang_jadi = b.id_barang) as total_bahan
                            FROM tbl_barang b 
                            JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                            WHERE k.nama_kategori = 'Barang Jadi' 
                            ORDER BY b.nama_barang ASC";
                    $result = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><b><?= $row['nama_barang']; ?></b></td>
                      <td><?= $row['satuan']; ?></td>
                      <td class="text-center">
                        <?php if($row['total_bahan'] > 0): ?>
                          <span class="badge badge-success"><?= $row['total_bahan']; ?> Bahan Disetting</span>
                        <?php else: ?>
                          <span class="badge badge-danger">Belum Ada Resep</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-center">
                        <a href="detail_bom.php?id=<?= $row['id_barang']; ?>" class="btn btn-primary btn-sm">
                          <i class="fas fa-cogs"></i> Atur Resep
                        </a>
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
    </div>
  </div>

<?php include 'views/layout/footer.php'; ?>

<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script>
  $(function () {
    $('#tabelBOM').DataTable({
      "paging": true, "lengthChange": true, "searching": true, "ordering": true, "info": true, "autoWidth": false, "responsive": true,
      "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>