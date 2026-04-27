<?php
session_start();
require_once 'config/database.php';

// Proses Update Pembayaran jika tombol Simpan di-klik
if (isset($_POST['simpan_pembayaran'])) {
    $id_penjualan = $_POST['id_penjualan'];
    $nominal_bayar = $_POST['nominal_bayar']; 
    $total_belanja = $_POST['total_belanja'];
    $dibayar_sebelumnya = $_POST['dibayar_sebelumnya'];

    // Hitung akumulasi pembayaran
    $total_dibayar_sekarang = $dibayar_sebelumnya + $nominal_bayar;

    // Tentukan status baru
    if ($total_dibayar_sekarang >= $total_belanja) {
        $status_pembayaran = 'Lunas';
        $total_dibayar_sekarang = $total_belanja; // Mencegah kelebihan bayar masuk ke DB
    } else {
        $status_pembayaran = 'DP';
    }

    // Eksekusi Update ke Database
    $query_update = "UPDATE tbl_penjualan 
                     SET jumlah_dibayar = '$total_dibayar_sekarang', 
                         status_pembayaran = '$status_pembayaran' 
                     WHERE id_penjualan = '$id_penjualan'";
                     
    if (mysqli_query($conn, $query_update)) {
        echo "<script>
                alert('Pembayaran berhasil diproses!');
                window.location.href = 'piutang.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses pembayaran! Error: ".mysqli_error($conn)."');
                window.history.back();
              </script>";
    }
    exit;
}

include 'views/layout/header.php';
include 'views/layout/sidebar.php';

// Ambil Data Transaksi berdasarkan ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT p.*, pel.nama_pelanggan 
                              FROM tbl_penjualan p 
                              JOIN tbl_pelanggan pel ON p.id_pelanggan = pel.id_pelanggan 
                              WHERE p.id_penjualan = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ada atau langsung akses url
if (!$data) {
    echo "<script>alert('Data tagihan tidak valid!'); window.location.href='piutang.php';</script>";
    exit;
}

// Kalkulasi untuk ditampilkan di Form
$total = $data['total_belanja'];
$sudah_bayar = isset($data['jumlah_dibayar']) ? $data['jumlah_dibayar'] : 0;
$sisa_tagihan = $total - $sudah_bayar;
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-money-bill-wave"></i> Form Pembayaran Piutang</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Detail Transaksi: <b><?= $data['no_nota']; ?></b></h3>
                        </div>
                        
                        <form action="" method="POST">
                            <div class="card-body">
                                <input type="hidden" name="id_penjualan" value="<?= $data['id_penjualan']; ?>">
                                <input type="hidden" name="total_belanja" value="<?= $total; ?>">
                                <input type="hidden" name="dibayar_sebelumnya" value="<?= $sudah_bayar; ?>">

                                <div class="form-group">
                                    <label>Nama Pelanggan</label>
                                    <input type="text" class="form-control" value="<?= $data['nama_pelanggan']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Total Tagihan Keseluruhan</label>
                                    <input type="text" class="form-control font-weight-bold" value="Rp <?= number_format($total,0,',','.'); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Sudah Dibayar Sebelumnya</label>
                                    <input type="text" class="form-control text-success" value="Rp <?= number_format($sudah_bayar,0,',','.'); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Sisa Tagihan Saat Ini</label>
                                    <input type="text" class="form-control text-danger font-weight-bold" value="Rp <?= number_format($sisa_tagihan,0,',','.'); ?>" readonly>
                                </div>
                                
                                <hr>
                                
                                <div class="form-group">
                                    <label>Masukkan Nominal Pembayaran (Rp)</label>
                                    <input type="number" name="nominal_bayar" class="form-control form-control-lg text-primary" placeholder="Contoh: 50000" min="1" max="<?= $sisa_tagihan; ?>" required autofocus>
                                    <small class="text-muted">*Nominal maksimal yang bisa diinput adalah sebesar Sisa Tagihan.</small>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <a href="piutang.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" name="simpan_pembayaran" class="btn btn-primary"><i class="fas fa-save"></i> Proses Pembayaran</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>