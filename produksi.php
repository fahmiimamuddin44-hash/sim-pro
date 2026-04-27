<?php
session_start();
require_once 'config/database.php';
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Daftar Surat Perintah Kerja (SPK)</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <a href="produksi_tambah.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Rencana Produksi</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. SPK</th>
                                <th>Tanggal</th>
                                <th>Nama Produk</th>
                                <th>Jumlah Rencana</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = "SELECT p.*, b.nama_barang, b.satuan 
                                    FROM tbl_produksi p 
                                    JOIN tbl_barang b ON p.id_barang = b.id_barang 
                                    ORDER BY p.id_produksi DESC";
                            $res = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($res)) {
                                $badge = ($row['status'] == 'Pending') ? 'badge-warning' : (($row['status'] == 'Diproses') ? 'badge-info' : 'badge-success');
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>SPK-<?= str_pad($row['id_produksi'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_produksi'])); ?></td>
                                    <td><?= $row['nama_barang']; ?></td>
                                    <td><?= $row['qty_rencana']; ?> <?= $row['satuan']; ?></td>
                                    <td><span class="badge <?= $badge; ?>"><?= $row['status']; ?></span></td>
                                    <td>
                                        <?php if($row['status'] == 'Pending'): ?>
                                            <a href="produksi_aksi.php?id=<?= $row['id_produksi']; ?>&status=Diproses" class="btn btn-info btn-sm">Mulai Masak</a>
                                        <?php elseif($row['status'] == 'Diproses'): ?>
                                            <a href="produksi_aksi.php?id=<?= $row['id_produksi']; ?>&status=Selesai" class="btn btn-success btn-sm">Selesaikan</a>
                                        <?php else: ?>
                                            <span class="text-success"><i class="fas fa-check"></i> Produksi Berhasil</span>
                                        <?php endif; ?>
                                    </td>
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