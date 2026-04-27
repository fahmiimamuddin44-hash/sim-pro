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
                    <h1><i class="fas fa-hand-holding-usd"></i> Data Piutang & Tagihan</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title mt-1">Monitoring Pembayaran Pelanggan</h3>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: hidden;">
                        <table id="tabelPiutang" class="table table-bordered table-striped table-hover text-sm w-100">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="12%">Tanggal</th>
                                    <th width="15%">No. Nota</th>
                                    <th class="text-left">Pelanggan</th>
                                    <th class="text-right">Total Tagihan</th>
                                    <th class="text-right">Sudah Dibayar</th>
                                    <th class="text-right">Sisa Piutang</th>
                                    <th width="10%">Status</th>
                                    <th width="10%"><i class="fas fa-cog"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // Asumsi tabel: tbl_penjualan memiliki kolom jumlah_dibayar & status_pembayaran
                                $query = "SELECT p.*, pel.nama_pelanggan 
                                          FROM tbl_penjualan p 
                                          JOIN tbl_pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
                                          ORDER BY p.id_penjualan DESC";
                                $result = mysqli_query($conn, $query);
                                
                                while($row = mysqli_fetch_assoc($result)){
                                    // Hitung sisa tagihan
                                    $total_belanja = isset($row['total_belanja']) ? $row['total_belanja'] : 0;
                                    $jumlah_dibayar = isset($row['jumlah_dibayar']) ? $row['jumlah_dibayar'] : 0;
                                    $sisa_piutang = $total_belanja - $jumlah_dibayar;

                                    // Tentukan Status Default jika kosong
                                    $status = isset($row['status_pembayaran']) && $row['status_pembayaran'] != '' ? $row['status_pembayaran'] : 'Belum Bayar';
                                    
                                    // Logika Warna Badge Status
                                    if(strtolower($status) == 'lunas' || $sisa_piutang <= 0) {
                                        $badge_status = 'badge-success';
                                        $status = 'Lunas';
                                    } elseif(strtolower($status) == 'dp' || ($jumlah_dibayar > 0 && $sisa_piutang > 0)) {
                                        $badge_status = 'badge-warning';
                                        $status = 'DP';
                                    } else {
                                        $badge_status = 'badge-danger';
                                        $status = 'Belum Bayar';
                                    }
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                    <td class="text-center"><b><?= $row['no_nota']; ?></b></td>
                                    <td><?= $row['nama_pelanggan']; ?></td>
                                    <td class="text-right">Rp <?= number_format($total_belanja,0,',','.'); ?></td>
                                    <td class="text-right text-success">Rp <?= number_format($jumlah_dibayar,0,',','.'); ?></td>
                                    <td class="text-right text-danger"><b>Rp <?= number_format($sisa_piutang,0,',','.'); ?></b></td>
                                    <td class="text-center">
                                        <span class="badge <?= $badge_status; ?> px-2 py-1"><?= strtoupper($status); ?></span>
                                    </td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <?php if($status != 'Lunas'){ ?>
                                            <a href="bayar_piutang.php?id=<?= $row['id_penjualan']; ?>" class="btn btn-primary btn-sm" title="Proses Pembayaran">
                                                <i class="fas fa-money-bill-wave"></i> Bayar
                                            </a>
                                        <?php } else { ?>
                                            <button class="btn btn-secondary btn-sm" disabled title="Sudah Lunas">
                                                <i class="fas fa-check-double"></i> Lunas
                                            </button>
                                        <?php } ?>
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
    $('#tabelPiutang').DataTable({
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