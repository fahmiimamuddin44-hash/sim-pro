<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    echo "ID PO tidak ditemukan.";
    exit;
}

$id_po = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil Data Header
$sql_header = "SELECT p.*, s.nama_supplier, s.no_telepon, s.alamat 
               FROM tbl_po p 
               JOIN tbl_supplier s ON p.id_supplier = s.id_supplier 
               WHERE p.id_po = '$id_po'";
$res_header = mysqli_query($conn, $sql_header);
$po = mysqli_fetch_assoc($res_header);

if (!$po) {
    echo "Data PO tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak PO - <?= $po['no_po']; ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 14px; color: #333; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; color: #666; }
        
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; padding: 3px; }
        
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .item-table th, .item-table td { border: 1px solid #333; padding: 8px 12px; }
        .item-table th { background-color: #f4f4f4; text-align: center; }
        .text-center { text-align: center; }
        
        .footer-ttd { width: 100%; margin-top: 50px; }
        .footer-ttd td { text-align: center; width: 50%; padding-top: 80px; }
        .footer-ttd td span { border-top: 1px solid #333; padding: 5px 40px; display: inline-block; font-weight: bold; }

        /* Sembunyikan tombol saat di-print */
        @media print {
            .btn-print { display: none !important; }
            body { padding: 0; margin: 0; }
        }
        .btn-print { 
            background: #007bff; color: white; border: none; 
            padding: 10px 20px; cursor: pointer; border-radius: 5px; 
            margin-bottom: 20px; display: block; width: 100%; font-size: 16px;
        }
        .btn-print:hover { background: #0056b3; }
    </style>
</head>
<body onload="window.print()">

<div class="container">
    <button class="btn-print" onclick="window.print()">🖨️ Cetak Dokumen / Save as PDF</button>

    <div class="header">
        <h2>PURCHASE ORDER (PO)</h2>
        <p>Sistem Informasi Manajemen Produksi (SIM-PRO)</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><b>No. PO</b></td>
            <td width="35%">: <?= $po['no_po']; ?></td>
            <td width="15%"><b>Kepada</b></td>
            <td width="35%">: <b><?= $po['nama_supplier']; ?></b></td>
        </tr>
        <tr>
            <td><b>Tanggal</b></td>
            <td>: <?= date('d/m/Y', strtotime($po['tanggal_po'])); ?></td>
            <td><b>No. Telp</b></td>
            <td>: <?= $po['no_telepon']; ?></td>
        </tr>
        <tr>
            <td><b>Keterangan</b></td>
            <td>: <?= $po['keterangan'] ? $po['keterangan'] : '-'; ?></td>
            <td><b>Alamat</b></td>
            <td>: <?= $po['alamat']; ?></td>
        </tr>
    </table>

    <table class="item-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="65%">Deskripsi Barang / Item</th>
                <th width="15%">Qty</th>
                <th width="15%">Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql_detail = "SELECT d.*, b.nama_barang, b.satuan 
                           FROM tbl_po_detail d 
                           JOIN tbl_barang b ON d.id_bahan_baku = b.id_barang 
                           WHERE d.id_po = '$id_po' 
                           ORDER BY d.id_detail_po ASC";
            $res_detail = mysqli_query($conn, $sql_detail);
            
            if(mysqli_num_rows($res_detail) > 0) {
                while($dt = mysqli_fetch_assoc($res_detail)) {
                    
                    // ==========================================
                    // LOGIKA KONVERSI PINTAR UNTUK CETAK
                    // ==========================================
                    $qty_tampil = floatval($dt['qty_pesan']);
                    $satuan_tampil = $dt['satuan'];
                    $satuan_lower = strtolower(trim($satuan_tampil)); 

                    // Konversi Gram ke Kg
                    if (($satuan_lower == 'gram' || $satuan_lower == 'gr' || $satuan_lower == 'g') && $qty_tampil >= 1000) {
                        $qty_tampil = $qty_tampil / 1000;
                        $satuan_tampil = 'Kg';
                    } 
                    // Konversi Ml ke Liter
                    elseif (($satuan_lower == 'ml' || $satuan_lower == 'milliliter') && $qty_tampil >= 1000) {
                        $qty_tampil = $qty_tampil / 1000;
                        $satuan_tampil = 'Liter';
                    }
                    // ==========================================

                    echo "<tr>
                            <td class='text-center'>{$no}</td>
                            <td>{$dt['nama_barang']}</td>
                            <td class='text-center'><b>{$qty_tampil}</b></td>
                            <td class='text-center'>{$satuan_tampil}</td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4' class='text-center'>Belum ada item pesanan.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <table class="footer-ttd">
        <tr>
            <td>
                Menyetujui,
                <br><br><br><br><br>
                <span>Direktur / Pemilik</span>
            </td>
            <td>
                Dibuat Oleh,
                <br><br><br><br><br>
                <span>Bagian Pembelian (Purchasing)</span>
            </td>
        </tr>
    </table>
</div>

</body>
</html>