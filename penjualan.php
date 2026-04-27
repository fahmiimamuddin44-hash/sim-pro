<?php
session_start();
require_once 'config/database.php';
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<style>
    div.dataTables_wrapper div.row:first-child {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: nowrap; 
        margin-bottom: 10px;
    }
    div.dataTables_wrapper div.dataTables_length {
        text-align: left !important;
        margin-bottom: 0;
    }
    div.dataTables_wrapper div.dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        font-weight: normal;
    }
    /* INI KUNCI UNTUK MENGECILKAN KOTAK ENTRIES */
    div.dataTables_wrapper div.dataTables_length select {
        margin: 0 5px;
        width: auto !important; 
        display: inline-block;
    }
    div.dataTables_wrapper div.dataTables_filter {
        text-align: right !important;
        margin-bottom: 0;
    }
    div.dataTables_wrapper div.dataTables_filter label {
        margin-bottom: 0;
        font-weight: normal;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        display: inline-block;
        width: auto !important;
        margin-left: 0.5em;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-file-invoice-dollar"></i> Data Penjualan</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title mt-1">Riwayat Transaksi Penjualan</h3>
                    <a href="penjualan_tambah.php" class="btn btn-success btn-sm float-right">
                        <i class="fas fa-plus"></i> Transaksi Baru
                    </a>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: hidden;">
                        <table id="tabelPenjualan" class="table table-bordered table-striped table-hover text-sm w-100">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="12%">Tanggal</th>
                                    <th width="15%">No. Nota</th>
                                    <th class="text-left">Pelanggan</th>
                                    <th width="12%">Level</th>
                                    <th width="15%" class="text-right">Total Belanja</th>
                                    <th width="15%"><i class="fas fa-cog"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // Query JOIN untuk mengambil data penjualan beserta nama pelanggannya
                                $query = "SELECT p.*, pel.nama_pelanggan, pel.level_member 
                                          FROM tbl_penjualan p 
                                          JOIN tbl_pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
                                          ORDER BY p.id_penjualan DESC";
                                $result = mysqli_query($conn, $query);
                                
                                while($row = mysqli_fetch_assoc($result)){
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                    <td class="text-center"><b><?= $row['no_nota']; ?></b></td>
                                    <td><?= $row['nama_pelanggan']; ?></td>
                                    <td class="text-center">
                                        <?php 
                                        // Beri warna badge sesuai level member agar cantik
                                        $lvl = $row['level_member'];
                                        $badge = 'badge-secondary';
                                        if($lvl == 'Distributor') $badge = 'badge-danger';
                                        elseif($lvl == 'Agen') $badge = 'badge-success';
                                        elseif($lvl == 'Reseller') $badge = 'badge-info';
                                        ?>
                                        <span class="badge <?= $badge; ?>"><?= $lvl; ?></span>
                                    </td>
                                    <td class="text-right">Rp <?= number_format($row['total_belanja'],0,',','.'); ?></td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="cetak_surat_jalan.php?id=<?= $row['id_penjualan']; ?>" target="_blank" class="btn btn-warning btn-sm" title="Cetak Surat Jalan">
                                            <i class="fas fa-truck"></i> Surat Jalan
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
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>

<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script>
  $(function () {
    $('#tabelPenjualan').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
      "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>