<?php
session_start();
require_once 'config/database.php';

// Pastikan ada ID PO yang diakses
if (!isset($_GET['id'])) {
    echo "<script>window.location='po.php';</script>";
    exit;
}

$id_po = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil Data Header PO
$sql_header = "SELECT p.*, s.nama_supplier, s.no_telepon, s.alamat 
               FROM tbl_po p 
               JOIN tbl_supplier s ON p.id_supplier = s.id_supplier 
               WHERE p.id_po = '$id_po'";
$res_header = mysqli_query($conn, $sql_header);
$po = mysqli_fetch_assoc($res_header);

// Jika PO tidak ditemukan
if (!$po) {
    echo "<script>alert('Data PO tidak ditemukan!'); window.location='po.php';</script>";
    exit;
}

// ==========================================
// LOGIKA TAMBAH & HAPUS ITEM PO
// ==========================================

if (isset($_POST['tambah_item']) && $po['status_po'] == 'Pending') {
    $id_bahan_baku = mysqli_real_escape_string($conn, $_POST['id_bahan_baku']);
    $qty_pesan     = mysqli_real_escape_string($conn, $_POST['qty_pesan']);

    // Cek apakah barang sudah ada di list PO ini, biar tidak dobel
    $cek = mysqli_query($conn, "SELECT id_detail_po FROM tbl_po_detail WHERE id_po='$id_po' AND id_bahan_baku='$id_bahan_baku'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Barang sudah ada di daftar! Hapus yang lama jika ingin mengubah jumlah.');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO tbl_po_detail (id_po, id_bahan_baku, qty_pesan) VALUES ('$id_po', '$id_bahan_baku', '$qty_pesan')");
        echo "<script>window.location='po_detail.php?id=$id_po';</script>";
    }
}

if (isset($_POST['hapus_item']) && $po['status_po'] == 'Pending') {
    $id_detail_po = mysqli_real_escape_string($conn, $_POST['id_detail_po']);
    mysqli_query($conn, "DELETE FROM tbl_po_detail WHERE id_detail_po = '$id_detail_po'");
    echo "<script>window.location='po_detail.php?id=$id_po';</script>";
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Purchase Order</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="po.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar PO</a>
                    <a href="cetak_po.php?id=<?= $id_po; ?>" target="_blank" class="btn btn-success"><i class="fas fa-print"></i> Cetak Dokumen PO</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary text-bold">Informasi PO</h5>
                            <table class="table table-sm table-borderless">
                                <tr><th width="30%">Nomor PO</th><td>: <b><?= $po['no_po']; ?></b></td></tr>
                                <tr><th>Tanggal</th><td>: <?= date('d/m/Y', strtotime($po['tanggal_po'])); ?></td></tr>
                                <tr><th>Status</th>
                                    <td>: 
                                        <?php 
                                        if($po['status_po'] == 'Pending') echo '<span class="badge badge-warning">Pending</span>';
                                        elseif($po['status_po'] == 'Selesai') echo '<span class="badge badge-success">Selesai (Diterima)</span>';
                                        ?>
                                    </td>
                                </tr>
                                <tr><th>Keterangan</th><td>: <?= $po['keterangan'] ? $po['keterangan'] : '-'; ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary text-bold">Kepada Supplier:</h5>
                            <table class="table table-sm table-borderless">
                                <tr><th width="30%">Nama</th><td>: <b><?= $po['nama_supplier']; ?></b></td></tr>
                                <tr><th>No. Telp</th><td>: <?= $po['no_telepon']; ?></td></tr>
                                <tr><th>Alamat</th><td>: <?= $po['alamat']; ?></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php if ($po['status_po'] == 'Pending') { ?>
                <div class="col-md-4">
                    <div class="card card-info">
                        <div class="card-header"><h3 class="card-title">Tambah Barang Pesanan</h3></div>
                        <form action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Pilih Bahan Baku / Kemasan</label>
                                    <select name="id_bahan_baku" class="form-control select2" required>
                                        <option value="">-- Pilih Barang --</option>
                                        <?php
                                        // Tampilkan semua barang KECUALI kategori yang mengandung kata "Jadi"
                                        $sql_brg = mysqli_query($conn, "
                                            SELECT b.id_barang, b.nama_barang, b.satuan, k.nama_kategori 
                                            FROM tbl_barang b 
                                            JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                                            WHERE k.nama_kategori NOT LIKE '%Jadi%' 
                                            ORDER BY k.nama_kategori ASC, b.nama_barang ASC
                                        ");
                                        while($brg = mysqli_fetch_assoc($sql_brg)) {
                                            echo "<option value='{$brg['id_barang']}'>{$brg['nama_barang']} ({$brg['satuan']})</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah Pesan (Qty)</label>
                                    <input type="number" step="0.01" name="qty_pesan" class="form-control" placeholder="Contoh: 1000" required>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" name="tambah_item" class="btn btn-info btn-block"><i class="fas fa-plus"></i> Masukkan ke PO</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php } ?>

                <div class="col-md-<?= ($po['status_po'] == 'Pending') ? '8' : '12'; ?>">
                    <div class="card card-success card-outline">
                        <div class="card-header"><h3 class="card-title text-bold">Daftar Barang Pesanan</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover text-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="10%">No</th>
                                        <th>Nama Barang</th>
                                        <th class="text-center">Qty Pesan</th>
                                        <th class="text-center">Satuan</th>
                                        <?php if ($po['status_po'] == 'Pending') { ?><th class="text-center" width="15%">Aksi</th><?php } ?>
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
                                            // LOGIKA KONVERSI PINTAR
                                            // ==========================================
                                            $qty_tampil = floatval($dt['qty_pesan']);
                                            $satuan_tampil = $dt['satuan'];
                                            $satuan_lower = strtolower(trim($satuan_tampil)); // Mengubah ke huruf kecil agar mudah dicek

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
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><b><?= $dt['nama_barang']; ?></b></td>
                                        <td class="text-center text-bold text-success"><?= $qty_tampil; ?></td>
                                        <td class="text-center"><span class="badge badge-info"><?= $satuan_tampil; ?></span></td>
                                        
                                        <?php if ($po['status_po'] == 'Pending') { ?>
                                        <td class="text-center">
                                            <form action="" method="POST">
                                                <input type="hidden" name="id_detail_po" value="<?= $dt['id_detail_po']; ?>">
                                                <button type="submit" name="hapus_item" class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang ini dari daftar PO?');"><i class="fas fa-times"></i></button>
                                            </form>
                                        </td>
                                        <?php } ?>
                                    </tr>
                                    <?php 
                                        } 
                                    } else {
                                        $colspan = ($po['status_po'] == 'Pending') ? 5 : 4;
                                        echo "<tr><td colspan='$colspan' class='text-center text-muted py-4'>Belum ada barang yang dimasukkan ke PO ini.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>