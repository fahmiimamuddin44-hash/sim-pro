<?php
session_start();
require_once 'config/database.php';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Penerimaan Barang Masuk</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <div class="card card-warning card-outline">
                <div class="card-header"><h3 class="card-title text-bold">Antrean PO Menunggu Diterima</h3></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable-standard">
                        <thead>
                            <tr>
                                <th>No. PO</th>
                                <th>Tanggal PO</th>
                                <th>Supplier</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_pending = "SELECT p.*, s.nama_supplier FROM tbl_po p JOIN tbl_supplier s ON p.id_supplier = s.id_supplier WHERE p.status_po = 'Pending' ORDER BY p.id_po ASC";
                            $res_pending = mysqli_query($conn, $sql_pending);
                            while($row = mysqli_fetch_assoc($res_pending)) {
                            ?>
                            <tr>
                                <td><b><?= $row['no_po']; ?></b></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_po'])); ?></td>
                                <td><?= $row['nama_supplier']; ?></td>
                                <td><?= $row['keterangan']; ?></td>
                                <td class="text-center">
                                    <a href="penerimaan_proses.php?id_po=<?= $row['id_po']; ?>" class="btn btn-sm btn-success text-bold">
                                        <i class="fas fa-box-open"></i> Terima Barang
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-success card-outline mt-4">
                <div class="card-header"><h3 class="card-title text-bold">Riwayat Penerimaan Barang</h3></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped datatable-standard">
                        <thead>
                            <tr>
                                <th>No. Surat Jalan</th>
                                <th>Tanggal Terima</th>
                                <th>Dari PO</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_riwayat = "SELECT t.*, p.no_po, s.nama_supplier 
                                            FROM tbl_penerimaan t 
                                            JOIN tbl_po p ON t.id_po = p.id_po 
                                            JOIN tbl_supplier s ON p.id_supplier = s.id_supplier 
                                            ORDER BY t.id_penerimaan DESC";
                            $res_riwayat = mysqli_query($conn, $sql_riwayat);
                            while($riw = mysqli_fetch_assoc($res_riwayat)) {
                            ?>
                            <tr>
                                <td><b><?= $riw['no_surat_jalan'] ?: '-'; ?></b></td>
                                <td><?= date('d/m/Y', strtotime($riw['tanggal_terima'])); ?></td>
                                <td><?= $riw['no_po']; ?></td>
                                <td><?= $riw['nama_supplier']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>

<script>
  $(function () {
    $(".datatable-standard").DataTable({
        "responsive": true, "autoWidth": false,
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>