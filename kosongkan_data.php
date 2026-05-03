<?php
session_start();
require_once 'config/database.php';

if (isset($_POST['konfirmasi_nuklir'])) {
    
    // Matikan cek foreign key agar tidak error saat menghapus tabel yang berelasi
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

    // DAFTAR SEMUA TABEL (Master + Transaksi)
    // tbl_users sengaja tidak dimasukkan agar akun login tidak terhapus
    $tables = [
        // Tabel Transaksi & Stok
        'tbl_produksi',
        'tbl_kartu_stok',
        'tbl_inventory',
        'tbl_penerimaan',
        'tbl_po',
        'tbl_po_detail',
        'tbl_penjualan',          // <-- Ditambahkan
        'tbl_penjualan_detail',   // <-- Ditambahkan
        
        // Tabel Master (Hati-hati, ini akan menghapus semua inputan awal)
        'tbl_barang',
        'tbl_bom',
        'tbl_supplier',
        'tbl_pelanggan',
        'tbl_kategori',
        'tbl_produk_harga'        // <-- Ditambahkan
    ];

    foreach ($tables as $table) {
        // Cek dulu apakah tabelnya ada di database untuk menghindari error
        $check_table = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
        if (mysqli_num_rows($check_table) > 0) {
            mysqli_query($conn, "TRUNCATE TABLE $table");
        }
    }

    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

    echo "<script>alert('Sistem BERHASIL dikosongkan total! Semua Master Data dan Transaksi telah hilang.'); window.location='index.php';</script>";
}
?>

<?php include 'views/layout/header.php'; ?>
<?php include 'views/layout/sidebar.php'; ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-radiation text-danger"></i> Factory Reset</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">Hapus Seluruh Data Sistem</h3>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-danger">
                        <h5><i class="icon fas fa-ban"></i> PERINGATAN TOTAL!</h5>
                        Tindakan ini akan menghapus **SEMUA DATA** tanpa terkecuali:
                        <ul class="text-left d-inline-block mt-2">
                            <li>Semua Master Barang, Harga & Bahan Baku</li>
                            <li>Semua Resep (BOM)</li>
                            <li>Semua Supplier & Pelanggan</li>
                            <li>Semua Riwayat Stok, Pembelian (PO), Produksi & Penjualan</li>
                        </ul>
                    </div>
                    
                    <p class="lead">Setelah tombol ditekan, aplikasi akan menjadi <strong>KOSONG MELONGPONG</strong> seperti baru (kecuali akun User/Admin).</p>
                    
                    <form action="" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN? Master barang, resep, dan transaksi penjualan juga akan ikut terhapus!')">
                        <button type="submit" name="konfirmasi_nuklir" class="btn btn-danger btn-block btn-lg">
                            <i class="fas fa-skull-crossbones"></i> SAYA MENGERTI, RESET TOTAL SEKARANG
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>