<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id_po'])) {
    echo "<script>window.location='penerimaan.php';</script>";
    exit;
}

$id_po = mysqli_real_escape_string($conn, $_GET['id_po']);

// Cek data PO
$sql_po = "SELECT p.*, s.nama_supplier FROM tbl_po p JOIN tbl_supplier s ON p.id_supplier = s.id_supplier WHERE p.id_po = '$id_po' AND p.status_po = 'Pending'";
$res_po = mysqli_query($conn, $sql_po);
$po = mysqli_fetch_assoc($res_po);

if (!$po) {
    echo "<script>alert('PO tidak ditemukan atau sudah selesai diterima.'); window.location='penerimaan.php';</script>";
    exit;
}

// PROSES SIMPAN PENERIMAAN
if (isset($_POST['simpan_penerimaan'])) {
    $tanggal_terima = mysqli_real_escape_string($conn, $_POST['tanggal_terima']);
    $no_surat_jalan = mysqli_real_escape_string($conn, $_POST['no_surat_jalan']);
    
    $id_bahan_bakus = $_POST['id_bahan_baku']; // Array
    $qty_masuks     = $_POST['qty_masuk'];     // Array
    $expired_dates  = $_POST['expired_date'];  // Array

    mysqli_begin_transaction($conn);
    try {
        // 1. Simpan Header Penerimaan
        $sql_terima = "INSERT INTO tbl_penerimaan (id_po, tanggal_terima, no_surat_jalan) VALUES ('$id_po', '$tanggal_terima', '$no_surat_jalan')";
        mysqli_query($conn, $sql_terima);
        $id_penerimaan = mysqli_insert_id($conn);

        // 2. Looping Data Barang yang diterima
        for ($i = 0; $i < count($id_bahan_bakus); $i++) {
            $id_brg = mysqli_real_escape_string($conn, $id_bahan_bakus[$i]);
            $qty    = mysqli_real_escape_string($conn, $qty_masuks[$i]);
            $exp    = mysqli_real_escape_string($conn, $expired_dates[$i]);

            // Insert ke tabel Inventory (Batch)
            mysqli_query($conn, "INSERT INTO tbl_inventory (id_penerimaan, id_barang, qty_masuk, stok_sisa, expired_date) 
                                 VALUES ('$id_penerimaan', '$id_brg', '$qty', '$qty', '$exp')");

            // Update Total Stok di Master Barang
            mysqli_query($conn, "UPDATE tbl_barang SET stok = stok + $qty WHERE id_barang = '$id_brg'");
            // Catat ke Kartu Stok (Mutasi IN)
            mysqli_query($conn, "INSERT INTO tbl_kartu_stok (id_barang, tanggal, jenis_mutasi, qty, keterangan) VALUES ('$id_brg', '$tanggal_terima', 'IN', '$qty', 'Penerimaan Barang SJ: $no_surat_jalan')");
        }

        // 3. Ubah Status PO menjadi Selesai
        mysqli_query($conn, "UPDATE tbl_po SET status_po = 'Selesai' WHERE id_po = '$id_po'");

        mysqli_commit($conn);
        echo "<script>alert('Barang berhasil diterima dan masuk ke gudang!'); window.location='penerimaan.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Gagal memproses penerimaan barang. Pastikan data sudah benar!'); window.location='penerimaan_proses.php?id_po=$id_po';</script>";
    }
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Proses Terima Barang (Surat Jalan)</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="" method="POST">
                
                <div class="card card-primary">
                    <div class="card-header"><h3 class="card-title">Data Pengiriman dari <?= $po['nama_supplier']; ?></h3></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nomor PO Ref.</label>
                                    <input type="text" class="form-control" value="<?= $po['no_po']; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal Diterima</label>
                                    <input type="date" name="tanggal_terima" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No. Surat Jalan Supplier</label>
                                    <input type="text" name="no_surat_jalan" class="form-control" placeholder="Contoh: SJ-998822" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-success">
                    <div class="card-header"><h3 class="card-title">Pengecekan Fisik & Expired Date</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-bordered text-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th class="text-center" width="15%">Qty Dipesan</th>
                                    <th class="text-center" width="20%">Qty Diterima</th>
                                    <th class="text-center" width="25%">Tanggal Kadaluarsa (Exp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_dtl = "SELECT d.*, b.nama_barang, b.satuan FROM tbl_po_detail d JOIN tbl_barang b ON d.id_bahan_baku = b.id_barang WHERE d.id_po = '$id_po'";
                                $res_dtl = mysqli_query($conn, $sql_dtl);
                                while($dt = mysqli_fetch_assoc($res_dtl)) {
                                    
                                    // ==========================================
                                    // LOGIKA KONVERSI PINTAR UNTUK TAMPILAN QTY DIPESAN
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
                                ?>
                                <tr>
                                    <td class="align-middle">
                                        <b><?= $dt['nama_barang']; ?></b>
                                        <input type="hidden" name="id_bahan_baku[]" value="<?= $dt['id_bahan_baku']; ?>">
                                    </td>
                                    
                                    <td class="align-middle text-center text-bold text-primary">
                                        <?= $qty_tampil . " " . $satuan_tampil; ?>
                                    </td>
                                    
                                    <td>
                                        <div class="input-group input-group-sm mb-1">
                                            <input type="number" step="0.01" name="qty_masuk[]" class="form-control text-center text-bold" value="<?= floatval($dt['qty_pesan']); ?>" required>
                                            <div class="input-group-append"><span class="input-group-text"><?= $dt['satuan']; ?></span></div>
                                        </div>
                                        <small class="text-muted d-block text-center">Masukkan dalam satuan <b><?= $dt['satuan']; ?></b></small>
                                    </td>
                                    
                                    <td>
                                        <input type="date" name="expired_date[]" class="form-control form-control-sm border-danger" required>
                                        <small class="text-danger">*Wajib diisi</small>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="simpan_penerimaan" class="btn btn-success btn-lg btn-block text-bold" onclick="return confirm('Pastikan Qty dan Expired Date sudah benar. Simpan ke sistem gudang?');">
                            <i class="fas fa-save"></i> Konfirmasi Barang Masuk
                        </button>
                    </div>
                </div>
                
            </form>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>