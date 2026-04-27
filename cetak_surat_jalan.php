<?php
session_start();
require_once 'config/database.php';

// Pastikan ada parameter ID Penjualan yang dikirim
$id_penjualan = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id_penjualan)) {
    die("Error: ID Penjualan tidak ditemukan.");
}

// 1. Ambil Data Header Transaksi & Pelanggan
$query_header = mysqli_query($conn, "
    SELECT p.*, pl.nama_pelanggan, pl.alamat, pl.no_hp 
    FROM tbl_penjualan p 
    JOIN tbl_pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
    WHERE p.id_penjualan = '$id_penjualan'
");
$data = mysqli_fetch_assoc($query_header);

if(!$data) {
    die("Error: Data transaksi tidak ditemukan di database.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan - <?php echo $data['id_penjualan']; ?></title>
    <style>
        /* CSS Khusus untuk Tampilan Cetak Surat Jalan */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; margin: 0; padding: 20px; color: #333; }
        .header-kop { border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .header-kop h1 { margin: 0; font-size: 26px; font-weight: bold; text-transform: uppercase; }
        .header-kop p { margin: 5px 0 0 0; font-size: 14px; }
        
        .title { text-align: center; font-size: 18px; font-weight: bold; text-decoration: underline; margin-bottom: 20px; letter-spacing: 1px; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 14px; }
        .info-table td { padding: 4px 8px; vertical-align: top; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 10px; text-align: left; }
        .data-table th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .data-table td.center { text-align: center; }
        
        .footer-ttd { width: 100%; margin-top: 40px; text-align: center; page-break-inside: avoid; }
        .footer-ttd td { width: 33.33%; padding-bottom: 80px; vertical-align: bottom; }
        .footer-ttd td span { display: block; border-top: 1px solid #000; width: 70%; margin: 0 auto; padding-top: 5px; font-weight: bold; }
        
        /* Menyembunyikan tombol saat kertas di-print */
        @media print {
            @page { margin: 1cm; }
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header-kop">
        <h1>SIM-PRO MANUFAKTUR</h1>
        <p>Jl. Kawasan Industri Terpadu Blok A-1, Kota Pabrik | Telp: (021) 123-4567 | Email: logistik@sim-pro.com</p>
    </div>

    <div class="title">SURAT JALAN / DELIVERY ORDER</div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>No. DO / Ref</strong></td>
            <td width="35%">: DO-<?php echo date('Ymd', strtotime($data['tanggal'])) . '-' . $id_penjualan; ?></td>
            <td width="15%"><strong>Kepada Yth.</strong></td>
            <td width="35%">: <b><?php echo strtoupper($data['nama_pelanggan']); ?></b></td>
        </tr>
        <tr>
            <td><strong>Tanggal Kirim</strong></td>
            <td>: <?php echo date('d-m-Y', strtotime($data['tanggal'] ?? date('Y-m-d'))); ?></td>
            <td><strong>Alamat</strong></td>
            <td rowspan="2">: <?php echo $data['alamat'] ?: '-'; ?></td>
        </tr>
        <tr>
            <td><strong>Pengirim</strong></td>
            <td>: Bagian Logistik / Gudang Jadi</td>
            <td></td>
        </tr>
        <tr>
            <td><strong>No. Polisi Kendaraan</strong></td>
            <td>: _______________________</td>
            <td><strong>No. Telp</strong></td>
            <td>: <?php echo $data['no_hp'] ?: '-'; ?></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Produk</th>
                <th width="25%">Nomor Batch (Traceability)</th>
                <th width="15%">Kuantitas</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 2. Ambil Data Detail Penjualan
            $query_detail = mysqli_query($conn, "
                SELECT d.*, b.nama_barang 
                FROM tbl_penjualan_detail d 
                JOIN tbl_barang b ON d.id_barang = b.id_barang 
                WHERE d.id_penjualan = '$id_penjualan'
            ");
            
            $no = 1;
            while($row = mysqli_fetch_assoc($query_detail)) {
                
                // --- LOGIKA TRACEABILITY NOMOR BATCH ---
                // Jika di tabel tbl_penjualan_detail Bos sudah menambahkan kolom 'no_batch' saat simpan, panggil langsung.
                // Jika belum, kita generate secara logis berdasarkan tanggal dan ID barang sebagai placeholder sementara.
                $no_batch = '';
                if(isset($row['no_batch']) && !empty($row['no_batch'])) {
                    $no_batch = $row['no_batch'];
                } else {
                    // Placeholder sistem FIFO simulasi (Format: BATCH-TAHUNBULAN-IDBARANG)
                    $no_batch = 'BTH-' . date('ym', strtotime($data['tanggal'] ?? date('Y-m-d'))) . '-' . str_pad($row['id_barang'], 3, '0', STR_PAD_LEFT);
                }

                echo "<tr>";
                echo "<td class='center'>{$no}</td>";
                echo "<td><strong>{$row['nama_barang']}</strong></td>";
                echo "<td class='center'><code>{$no_batch}</code></td>";
                echo "<td class='center'><strong>{$row['qty']}</strong> Pcs/Ball</td>";
                echo "<td></td>"; // Sengaja dikosongkan untuk catatan tulisan tangan supir/gudang
                echo "</tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>

    <p style="font-size: 12px; font-style: italic;">* Harap periksa barang sebelum kurir meninggalkan lokasi. Barang yang sudah diterima dan ditandatangani tidak dapat dikembalikan kecuali ada kesepakatan klaim retur.</p>

    <table class="footer-ttd">
        <tr>
            <td>
                Penerima / Pelanggan,<br><br><br><br><br>
                <span>( Nama Jelas & Cap Toko )</span>
            </td>
            <td>
                Pengemudi / Ekspedisi,<br><br><br><br><br>
                <span>( Nama Supir )</span>
            </td>
            <td>
                Hormat Kami,<br><br><br><br><br>
                <span>( Bagian Logistik SIM-PRO )</span>
            </td>
        </tr>
    </table>

    <div class="no-print" style="margin-top: 30px; text-align: center; background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background-color: #28a745; color: white; border: none; border-radius: 4px;">🖨️ Cetak Dokumen</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background-color: #dc3545; color: white; border: none; border-radius: 4px; margin-left: 10px;">Tutup Tab</button>
    </div>

</body>
</html>