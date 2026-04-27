<?php
session_start();
require_once 'config/database.php';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';

// Set default filter tanggal (Awal bulan s/d Hari ini)
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// Query Data Penjualan + JOIN ke tbl_pelanggan berdasarkan id_pelanggan
$query = "SELECT p.tanggal, p.no_nota, p.total_belanja, pl.nama_pelanggan 
          FROM tbl_penjualan p 
          LEFT JOIN tbl_pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
          WHERE DATE(p.tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir' 
          ORDER BY p.tanggal DESC";
$result = mysqli_query($conn, $query);

$total_omzet = 0;

// Fungsi untuk format tanggal bahasa Indonesia
function tgl_indo($tanggal){
    $bulan = array (
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>

<style>
    @media print {
        .main-header, .main-sidebar, .card-header, .btn, .form-filter { display: none !important; }
        .content-wrapper { margin-left: 0 !important; padding-top: 0 !important; background-color: #fff !important; }
        .card { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; text-align: center; margin-bottom: 25px; }
        table { width: 100% !important; border-collapse: collapse !important; }
        th, td { padding: 8px !important; border: 1px solid #000 !important; }
        th { background-color: #f2f2f2 !important; color: #000 !important; -webkit-print-color-adjust: exact; }
    }
    .print-header { display: none; }
    .table-laporan th, .table-laporan td { vertical-align: middle; padding: 12px; }
    .tfoot-laporan { font-size: 1.1em; background-color: #f4f6f9; }
</style>

<div class="content-wrapper">
    <div class="content-header form-filter">
        <div class="container-fluid">
            <h1 class="m-0"><i class="fas fa-file-invoice-dollar text-primary"></i> Laporan Rekap Penjualan</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            
            <div class="card card-primary card-outline form-filter">
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="text-muted">Dari Tanggal</label>
                                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="text-muted">Sampai Tanggal</label>
                                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter Data</button>
                                <a href="laporan_penjualan.php" class="btn btn-default"><i class="fas fa-sync-alt"></i> Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header form-filter">
                    <h3 class="card-title font-weight-bold mt-1">Hasil Laporan Penjualan</h3>
                    <div class="card-tools">
                        <button onclick="window.print()" class="btn btn-success"><i class="fas fa-print"></i> Cetak Dokumen</button>
                    </div>
                </div>
                <div class="card-body p-0"> 
                    
                    <div class="print-header">
                        <h2>LAPORAN PENJUALAN PABRIK</h2>
                        <p><strong>Periode:</strong> <?= tgl_indo(date('Y-m-d', strtotime($tgl_awal))); ?> s/d <?= tgl_indo(date('Y-m-d', strtotime($tgl_akhir))); ?></p>
                        <hr style="border-top: 2px solid #000;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-laporan mb-0">
                            <thead class="bg-dark text-white text-center">
                                <tr>
                                    <th width="5%">No.</th>
                                    <th width="15%">Tanggal Transaksi</th>
                                    <th width="25%">No. Nota</th>
                                    <th width="25%">Nama Pelanggan</th>
                                    <th width="30%">Total Belanja (Omzet)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if($result && mysqli_num_rows($result) > 0):
                                    while($row = mysqli_fetch_assoc($result)): 
                                        $omzet_baris = $row['total_belanja'] ? $row['total_belanja'] : 0;
                                        $total_omzet += $omzet_baris;
                                        
                                        // Nama pelanggan dari tabel pelanggan (jika null, tulis Pelanggan Umum)
                                        $nama_pelanggan = !empty($row['nama_pelanggan']) ? $row['nama_pelanggan'] : "Pelanggan Umum";
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= tgl_indo(date('Y-m-d', strtotime($row['tanggal']))); ?></td>
                                    
                                    <td class="text-center"><strong><?= htmlspecialchars($row['no_nota']); ?></strong></td>
                                    
                                    <td><i class="fas fa-user-circle text-muted mr-1"></i> <?= htmlspecialchars($nama_pelanggan); ?></td>
                                    
                                    <td class="text-right text-success font-weight-bold">Rp <?= number_format($omzet_baris, 0, ',', '.'); ?></td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else: 
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-3x mb-3"></i><br>
                                        Tidak ada transaksi penjualan pada rentang tanggal tersebut.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="tfoot-laporan font-weight-bold">
                                <tr>
                                    <td colspan="4" class="text-right">TOTAL OMZET PERIODE INI :</td>
                                    <td class="text-right text-primary" style="font-size: 1.2em;">Rp <?= number_format($total_omzet, 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>