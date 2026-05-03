<?php
session_start();
require_once 'config/database.php';

// Ambil filter kategori dari URL (GET)
$id_kategori_filter = isset($_GET['id_kategori']) ? mysqli_real_escape_string($conn, $_GET['id_kategori']) : '';

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Stok Gudang (Detail Batch)</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title text-bold">Filter Pencarian</h3>
                </div>
                <div class="card-body">
                    <form action="" method="GET" class="form-inline">
                        <label class="mr-3">Kategori Barang:</label>
                        <select name="id_kategori" class="form-control mr-3" style="min-width: 250px;">
                            <option value="">-- Tampilkan Semua Kategori --</option>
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
                            <a href="gudang.php" class="btn btn-default ml-2">Reset</a>
                        <?php } ?>
                    </form>
                </div>
            </div>

            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title text-bold">Monitor Inventaris & Expired Date</h3>
                </div>
                <div class="card-body">
                    <table id="tabelGudang" class="table table-bordered table-striped text-sm">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Kategori</th>
                                <th width="30%">Nama Barang</th>
                                <th width="15%">Sisa Stok (Batch)</th>
                                <th width="15%">Tgl Expired</th>
                                <th width="20%">Status Expired</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $today = date('Y-m-d');

                            // Logika Filter SQL
                            $where_clause = "";
                            if ($id_kategori_filter != '') {
                                $where_clause = " AND b.id_kategori = '$id_kategori_filter' ";
                            }

                            // Mengambil data inventory yang stoknya masih ada, digabungkan dengan master barang
                            $sql = "SELECT i.*, b.nama_barang, b.satuan, k.nama_kategori 
                                    FROM tbl_inventory i
                                    JOIN tbl_barang b ON i.id_barang = b.id_barang
                                    JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
                                    WHERE i.stok_sisa > 0 $where_clause
                                    ORDER BY i.expired_date ASC, b.nama_barang ASC";
                            
                            $res = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($res)) {
                                
                                // Kalkulasi selisih hari untuk indikator peringatan
                                $exp_date = $row['expired_date'];
                                $diff_days = (strtotime($exp_date) - strtotime($today)) / (60 * 60 * 24);
                                
                                // Pembuatan Label Status
                                if ($diff_days < 0) {
                                    $status_label = "<span class='badge badge-danger px-2 py-1'><i class='fas fa-times-circle'></i> KEDALUWARSA</span>";
                                    $text_color = "text-danger text-bold";
                                } elseif ($diff_days <= 30) {
                                    $status_label = "<span class='badge badge-warning px-2 py-1'><i class='fas fa-exclamation-triangle'></i> Sisa " . floor($diff_days) . " Hari</span>";
                                    $text_color = "text-warning text-bold";
                                } else {
                                    $status_label = "<span class='badge badge-success px-2 py-1'><i class='fas fa-check-circle'></i> Aman</span>";
                                    $text_color = "text-success text-bold";
                                }

                                // ==========================================
                                // LOGIKA KONVERSI PINTAR UNTUK TAMPILAN STOK GUDANG
                                // ==========================================
                                $stok_tampil = floatval($row['stok_sisa']);
                                $satuan_tampil = $row['satuan'];
                                $satuan_lower = strtolower(trim($satuan_tampil)); 

                                // Konversi Gram ke Kg
                                if (($satuan_lower == 'gram' || $satuan_lower == 'gr' || $satuan_lower == 'g') && $stok_tampil >= 1000) {
                                    $stok_tampil = $stok_tampil / 1000;
                                    $satuan_tampil = 'Kg';
                                } 
                                // Konversi Ml ke Liter
                                elseif (($satuan_lower == 'ml' || $satuan_lower == 'milliliter') && $stok_tampil >= 1000) {
                                    $stok_tampil = $stok_tampil / 1000;
                                    $satuan_tampil = 'Liter';
                                }
                                // ==========================================
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><span class="badge badge-info"><?= $row['nama_kategori']; ?></span></td>
                                <td><b><?= $row['nama_barang']; ?></b> <br> <small class="text-muted">Batch ID: #INV-<?= $row['id_inventory']; ?></small></td>
                                
                                <td class="text-center text-bold text-primary" style="font-size: 15px;">
                                    <?= $stok_tampil . " <small class='text-muted'>{$satuan_tampil}</small>"; ?>
                                </td>
                                
                                <td class="text-center <?= $text_color; ?>">
                                    <?= date('d/m/Y', strtotime($row['expired_date'])); ?>
                                </td>
                                <td class="text-center"><?= $status_label; ?></td>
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
    $('#tabelGudang').DataTable({
        "responsive": true, 
        "autoWidth": false,
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" },
        "order": [[ 4, "asc" ]] 
    });
});
</script>