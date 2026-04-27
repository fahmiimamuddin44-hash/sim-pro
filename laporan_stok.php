<?php
session_start();
require_once 'config/database.php';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';

// Ambil data stok barang gabung dengan kategori
$query = "SELECT b.*, k.nama_kategori 
          FROM tbl_barang b 
          LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
          ORDER BY k.nama_kategori ASC, b.nama_barang ASC";
$result = mysqli_query($conn, $query);

// Fungsi Pintar untuk Konversi Satuan Otomatis (Gram -> KG, Ml -> Liter)
function konversiSatuan($jumlah, $satuan) {
    $satuan_cek = strtolower(trim($satuan));
    $jumlah = (float)$jumlah; 
    
    $hasil_nilai = $jumlah;
    $hasil_satuan = $satuan;
    
    // Logic Konversi Berat
    if ($satuan_cek === 'gram' || $satuan_cek === 'gr') {
        if ($jumlah >= 1000) {
            $hasil_nilai = $jumlah / 1000;
            $hasil_satuan = 'KG';
        }
    } 
    // Logic Konversi Cairan (Opsional)
    elseif ($satuan_cek === 'ml' || $satuan_cek === 'mililiter') {
        if ($jumlah >= 1000) {
            $hasil_nilai = $jumlah / 1000;
            $hasil_satuan = 'Liter';
        }
    }
    
    // Format desimal ala Indonesia (contoh: 5.5 jadi 5,5)
    if (floor($hasil_nilai) == $hasil_nilai) {
        $format_angka = number_format($hasil_nilai, 0, ',', '.');
    } else {
        $format_angka = number_format($hasil_nilai, 2, ',', '.');
        // Hilangkan angka 0 berlebih di belakang koma (misal 5,50 jadi 5,5)
        $format_angka = rtrim(rtrim($format_angka, '0'), ',');
    }
    
    return [
        'angka' => $format_angka, 
        'satuan' => htmlspecialchars(strtoupper($hasil_satuan)) // Jadikan huruf besar biar rapi
    ];
}
?>

<style>
    @media print {
        .main-header, .main-sidebar, .card-header, .btn, .breadcrumb { display: none !important; }
        .content-wrapper { margin-left: 0 !important; padding-top: 0 !important; background-color: #fff !important; }
        .card { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; text-align: center; margin-bottom: 20px; }
        table { width: 100% !important; border-collapse: collapse !important; }
        th, td { padding: 8px !important; border: 1px solid #000 !important; }
        th { background-color: #f2f2f2 !important; color: #000 !important; -webkit-print-color-adjust: exact; }
    }
    .print-header { display: none; }
    .table-stok th, .table-stok td { vertical-align: middle; }
</style>

<div class="content-wrapper">
    <div class="content-header text-dark">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-boxes text-info"></i> Laporan Posisi Stok Gudang</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold mt-1">Data Real-time Aset Gudang</h3>
                    <div class="card-tools">
                        <button onclick="window.print()" class="btn btn-success"><i class="fas fa-print"></i> Cetak / Ekspor PDF</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    
                    <div class="print-header">
                        <h2>LAPORAN STOK GUDANG PABRIK</h2>
                        <p><strong>Dicetak pada:</strong> <?= date('d/m/Y H:i:s'); ?></p>
                        <hr style="border-top: 2px solid #000;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover table-stok mb-0">
                            <thead class="bg-dark text-white text-center">
                                <tr>
                                    <th width="5%">No.</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang / Bahan Baku</th>
                                    <th class="text-right">Batas Min</th>
                                    <th class="text-right bg-secondary">Sisa Stok Aktual</th>
                                    <th width="10%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if(mysqli_num_rows($result) > 0):
                                    while($row = mysqli_fetch_assoc($result)): 
                                        // Penentuan Status
                                        $status = '<span class="badge badge-success px-3 py-2">Aman</span>';
                                        $text_color = "";
                                        if ($row['stok'] <= 0) {
                                            $status = '<span class="badge badge-danger px-3 py-2">Habis</span>';
                                            $text_color = "text-danger";
                                        } elseif ($row['stok'] <= $row['stok_min']) {
                                            $status = '<span class="badge badge-warning px-3 py-2">Kritis</span>';
                                            $text_color = "text-warning";
                                        }
                                        
                                        // Eksekusi Konversi Satuan untuk Stok Minimal & Sisa Stok
                                        $min_konversi = konversiSatuan($row['stok_min'], $row['satuan']);
                                        $stok_konversi = konversiSatuan($row['stok'], $row['satuan']);
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama_barang']); ?></strong></td>
                                    
                                    <td class="text-right text-muted">
                                        <?= $min_konversi['angka']; ?> <small><?= $min_konversi['satuan']; ?></small>
                                    </td>
                                    
                                    <td class="text-right font-weight-bold <?= $text_color; ?>" style="font-size: 1.1em;">
                                        <?= $stok_konversi['angka']; ?> <small class="text-dark"><?= $stok_konversi['satuan']; ?></small>
                                    </td>
                                    
                                    <td class="text-center"><?= $status; ?></td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else: 
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Data barang di gudang kosong.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>