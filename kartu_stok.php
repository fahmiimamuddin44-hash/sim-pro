<?php
session_start();
require_once 'config/database.php';

// ==========================================
// FUNGSI BANTUAN: KONVERSI PINTAR
// ==========================================
function konversiPintar($qty, $satuan) {
    $qty_tampil = floatval($qty);
    $satuan_tampil = $satuan;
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

    return ['qty' => $qty_tampil, 'satuan' => $satuan_tampil];
}
// ==========================================

// Ambil filter kategori dan ID barang dari URL (GET)
$id_kategori_filter = isset($_GET['id_kategori']) ? mysqli_real_escape_string($conn, $_GET['id_kategori']) : '';
$id_barang_pilih = isset($_GET['id_barang']) ? mysqli_real_escape_string($conn, $_GET['id_barang']) : '';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Kartu Stok (Mutasi Gudang)</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <?php if ($id_barang_pilih == '') { ?>
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title text-bold">Filter Pencarian</h3>
                </div>
                <div class="card-body">
                    <form action="" method="GET" class="form-inline">
                        <label class="mr-3">Filter Kategori:</label>
                        <select name="id_kategori" class="form-control mr-3" style="min-width: 200px;">
                            <option value="">-- Semua Kategori --</option>
                            <?php
                            $sql_kat = mysqli_query($conn, "SELECT * FROM tbl_kategori ORDER BY nama_kategori ASC");
                            while($kat = mysqli_fetch_assoc($sql_kat)) {
                                $sel = ($kat['id_kategori'] == $id_kategori_filter) ? 'selected' : '';
                                echo "<option value='{$kat['id_kategori']}' $sel>{$kat['nama_kategori']}</option>";
                            }
                            ?>
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan Filter</button>
                        <?php if($id_kategori_filter != '') { ?>
                            <a href="kartu_stok.php" class="btn btn-default ml-2">Reset</a>
                        <?php } ?>
                    </form>
                </div>
            </div>

            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title text-bold">Daftar Stok Barang</h3>
                </div>
                <div class="card-body">
                    <table id="tabelSemuaBarang" class="table table-bordered table-striped text-sm">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="15%">Kategori</th>
                                <th width="40%">Nama Barang</th>
                                <th width="20%" class="text-center">Stok Saat Ini</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Logika Filter SQL
                            $where_clause = "";
                            if ($id_kategori_filter != '') {
                                $where_clause = " WHERE b.id_kategori = '$id_kategori_filter' ";
                            }

                            $sql_all = "SELECT b.*, k.nama_kategori 
                                        FROM tbl_barang b 
                                        JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                                        $where_clause
                                        ORDER BY k.nama_kategori ASC, b.nama_barang ASC";
                            
                            $res_all = mysqli_query($conn, $sql_all);
                            while($row = mysqli_fetch_assoc($res_all)) {
                                // Terapkan Konversi Pintar pada Total Stok
                                $stok_konv = konversiPintar($row['stok'], $row['satuan']);
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><span class="badge badge-info"><?= $row['nama_kategori']; ?></span></td>
                                <td><b><?= $row['nama_barang']; ?></b></td>
                                <td class="text-center text-bold text-success" style="font-size: 15px;">
                                    <?= $stok_konv['qty'] . " " . $stok_konv['satuan']; ?>
                                </td>
                                <td class="text-center">
                                    <a href="kartu_stok.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-history"></i> Lihat Riwayat
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php } else { 
                // TAMPILAN 2: DETAIL MUTASI BARANG TERPILIH
                $info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_barang, satuan, stok FROM tbl_barang WHERE id_barang = '$id_barang_pilih'"));
                $satuan = $info['satuan']; 
                
                // Terapkan Konversi Pintar pada Sisa Stok Header
                $info_stok_konv = konversiPintar($info['stok'], $satuan);
            ?>
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title text-bold">
                        Riwayat Pergerakan: <?= $info['nama_barang']; ?>
                    </h3>
                    <div class="card-tools">
                        <a href="kartu_stok.php" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Barang</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Sisa Stok di Gudang:</h5>
                        <span class="badge badge-success" style="font-size: 18px;">
                            <?= $info_stok_konv['qty'] . " " . $info_stok_konv['satuan']; ?>
                        </span>
                    </div>
                    <table class="table table-bordered table-striped text-sm m-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th width="10%">Status</th>
                                <th width="35%">Keterangan Dokumen</th>
                                <th width="13%">Qty IN</th>
                                <th width="13%">Qty OUT</th>
                                <th width="14%">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_mutasi = "SELECT * FROM tbl_kartu_stok WHERE id_barang = '$id_barang_pilih' ORDER BY tanggal ASC, id_mutasi ASC";
                            $res_mutasi = mysqli_query($conn, $sql_mutasi);
                            
                            $saldo_berjalan = 0;

                            if(mysqli_num_rows($res_mutasi) > 0) {
                                while($row = mysqli_fetch_assoc($res_mutasi)) {
                                    $qty_in = 0;
                                    $qty_out = 0;

                                    if ($row['jenis_mutasi'] == 'IN') {
                                        $qty_in = floatval($row['qty']);
                                        $saldo_berjalan += $qty_in;
                                        $badge = "<span class='badge badge-success px-2'>IN &nbsp;<i class='fas fa-arrow-down'></i></span>";
                                    } else {
                                        $qty_out = floatval($row['qty']);
                                        $saldo_berjalan -= $qty_out;
                                        $badge = "<span class='badge badge-danger px-2'>OUT <i class='fas fa-arrow-up'></i></span>";
                                    }

                                    // Terapkan Konversi Pintar pada setiap pergerakan dan saldo
                                    $in_konv = konversiPintar($qty_in, $satuan);
                                    $out_konv = konversiPintar($qty_out, $satuan);
                                    $saldo_konv = konversiPintar($saldo_berjalan, $satuan);
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                <td class="text-center align-middle"><?= $badge; ?></td>
                                <td class="align-middle"><?= $row['keterangan']; ?></td>
                                
                                <td class="text-right text-success text-bold align-middle">
                                    <?= $qty_in > 0 ? $in_konv['qty'] . " <small class='text-muted'>{$in_konv['satuan']}</small>" : '-'; ?>
                                </td>
                                <td class="text-right text-danger text-bold align-middle">
                                    <?= $qty_out > 0 ? $out_konv['qty'] . " <small class='text-muted'>{$out_konv['satuan']}</small>" : '-'; ?>
                                </td>
                                <td class="text-right text-primary text-bold align-middle">
                                    <?= $saldo_konv['qty'] . " <small class='text-muted'>{$saldo_konv['satuan']}</small>"; ?>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada riwayat pergerakan (IN/OUT) untuk barang ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>

        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>

<script>
$(function () {
    if ($('#tabelSemuaBarang').length) {
        $('#tabelSemuaBarang').DataTable({
            "responsive": true, 
            "autoWidth": false,
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
        });
    }
});
</script>