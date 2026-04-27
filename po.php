<?php
session_start();
require_once 'config/database.php';

// ==========================================
// LOGIKA PEMBUATAN PO BARU
// ==========================================

// Auto-Generate Nomor PO (Format: PO-YYYYMMDD-001)
$tgl_sekarang = date('Ymd');
$sql_cek = mysqli_query($conn, "SELECT MAX(no_po) as last_po FROM tbl_po WHERE no_po LIKE 'PO-$tgl_sekarang-%'");
$data = mysqli_fetch_assoc($sql_cek);
$last_no = $data['last_po'];
if ($last_no) {
    $urut = (int)substr($last_no, -3) + 1;
} else {
    $urut = 1;
}
$no_po_baru = "PO-" . $tgl_sekarang . "-" . sprintf("%03s", $urut);

// Proses Simpan PO
if (isset($_POST['simpan_po'])) {
    $no_po       = mysqli_real_escape_string($conn, $_POST['no_po']);
    $tanggal_po  = mysqli_real_escape_string($conn, $_POST['tanggal_po']);
    $id_supplier = mysqli_real_escape_string($conn, $_POST['id_supplier']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $sql = "INSERT INTO tbl_po (no_po, tanggal_po, id_supplier, keterangan) VALUES ('$no_po', '$tanggal_po', '$id_supplier', '$keterangan')";
    if (mysqli_query($conn, $sql)) {
        // Ambil ID PO yang baru saja dibuat untuk langsung diarahkan ke halaman detail
        $id_po_baru = mysqli_insert_id($conn);
        echo "<script>alert('PO Berhasil Dibuat! Silakan masukkan daftar barang.'); window.location='po_detail.php?id=$id_po_baru';</script>";
    } else {
        echo "<script>alert('Gagal membuat PO!'); window.location='po.php';</script>";
    }
}

// Proses Hapus PO (Hanya bisa jika status masih Pending)
if (isset($_POST['hapus_po'])) {
    $id_po = mysqli_real_escape_string($conn, $_POST['id_po']);
    mysqli_query($conn, "DELETE FROM tbl_po WHERE id_po = '$id_po'");
    echo "<script>alert('PO berhasil dibatalkan/dihapus!'); window.location='po.php';</script>";
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Purchase Order (PO) Bahan Baku</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header"><h3 class="card-title">Buat PO Baru</h3></div>
                        <form action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nomor PO</label>
                                    <input type="text" name="no_po" class="form-control text-bold text-primary" value="<?= $no_po_baru; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal PO</label>
                                    <input type="date" name="tanggal_po" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Pilih Supplier</label>
                                    <select name="id_supplier" class="form-control select2" required>
                                        <option value="">-- Pilih Supplier --</option>
                                        <?php
                                        $sql_sup = mysqli_query($conn, "SELECT * FROM tbl_supplier ORDER BY nama_supplier ASC");
                                        while($sup = mysqli_fetch_assoc($sql_sup)) {
                                            echo "<option value='{$sup['id_supplier']}'>{$sup['nama_supplier']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Keterangan Tambahan</label>
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Tolong dikirim pagi hari"></textarea>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" name="simpan_po" class="btn btn-primary btn-block text-bold">
                                    <i class="fas fa-file-signature"></i> Buat Dokumen PO
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-outline card-primary">
                        <div class="card-body">
                            <table id="tabelPO" class="table table-bordered table-striped text-sm">
                                <thead>
                                    <tr>
                                        <th>No. PO</th>
                                        <th>Tanggal</th>
                                        <th>Supplier</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_po = "SELECT p.*, s.nama_supplier 
                                               FROM tbl_po p 
                                               JOIN tbl_supplier s ON p.id_supplier = s.id_supplier 
                                               ORDER BY p.id_po DESC";
                                    $res_po = mysqli_query($conn, $sql_po);
                                    while($row = mysqli_fetch_assoc($res_po)) {
                                        // Warna Badge Status
                                        if($row['status_po'] == 'Pending') $badge = 'badge-warning';
                                        elseif($row['status_po'] == 'Selesai') $badge = 'badge-success';
                                        else $badge = 'badge-danger';
                                    ?>
                                    <tr>
                                        <td><b><?= $row['no_po']; ?></b></td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal_po'])); ?></td>
                                        <td><?= $row['nama_supplier']; ?></td>
                                        <td class="text-center"><span class="badge <?= $badge; ?>"><?= $row['status_po']; ?></span></td>
                                        <td class="text-center">
                                            <a href="po_detail.php?id=<?= $row['id_po']; ?>" class="btn btn-sm btn-info" title="Isi/Lihat Barang">
                                                <i class="fas fa-search-plus"></i> Detail & Cetak
                                            </a>
                                            <?php if($row['status_po'] == 'Pending') { ?>
                                            <form action="" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan PO ini?');">
                                                <input type="hidden" name="id_po" value="<?= $row['id_po']; ?>">
                                                <button type="submit" name="hapus_po" class="btn btn-sm btn-danger" title="Hapus PO"><i class="fas fa-trash"></i></button>
                                            </form>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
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

<script>
  $(function () {
    $("#tabelPO").DataTable({
        "responsive": true, "autoWidth": false, "order": [[ 0, "desc" ]],
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
    });
  });
</script>