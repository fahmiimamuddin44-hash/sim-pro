<?php
require_once 'config/database.php';

$id = $_GET['id'];
$status = $_GET['status'];
$tgl_sekarang = date('Y-m-d');

if($status == 'Diproses') {
    mysqli_query($conn, "UPDATE tbl_produksi SET status = 'Diproses' WHERE id_produksi = '$id'");
    header("Location: produksi.php");
    exit();
} 

elseif($status == 'Selesai') {
    // 1. Ambil Data SPK
    $spk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_produksi WHERE id_produksi = '$id'"));
    $id_jadi = $spk['id_barang'];
    $qty_jadi = $spk['qty_rencana'];

    // --- VALIDASI STOK SEBELUM PROSES (CEK APAKAH CUKUP?) ---
    $res_bom_cek = mysqli_query($conn, "SELECT id_bahan_baku, qty_dibutuhkan FROM tbl_bom WHERE id_barang_jadi = '$id_jadi'");
    while($bom_cek = mysqli_fetch_assoc($res_bom_cek)) {
        $id_bahan = $bom_cek['id_bahan_baku'];
        $total_butuh = $bom_cek['qty_dibutuhkan'] * $qty_jadi;
        
        // Cek total stok tersedia di tbl_inventory
        $cek_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok_sisa) as total_stok FROM tbl_inventory WHERE id_barang = '$id_bahan'"));
        
        if($cek_stok['total_stok'] < $total_butuh) {
            // Jika ada satu saja bahan yang kurang, batalkan semua!
            echo "<script>alert('Gagal! Stok bahan baku tidak mencukupi untuk menyelesaikan produksi ini.'); window.location='produksi.php';</script>";
            exit();
        }
    }

    // --- JIKA LOLOS VALIDASI, MULAI EKSEKUSI ---
    $res_bom = mysqli_query($conn, "SELECT id_bahan_baku, qty_dibutuhkan FROM tbl_bom WHERE id_barang_jadi = '$id_jadi'");

    while($bom = mysqli_fetch_assoc($res_bom)) {
        $id_bahan = $bom['id_bahan_baku'];
        $total_butuh = $bom['qty_dibutuhkan'] * $qty_jadi;
        $total_dipotong = $total_butuh; // Simpan untuk update tbl_barang nanti

        // Potong di tbl_inventory (Logika FEFO)
        $res_inv = mysqli_query($conn, "SELECT * FROM tbl_inventory WHERE id_barang = '$id_bahan' AND stok_sisa > 0 ORDER BY expired_date ASC");

        while($inv = mysqli_fetch_assoc($res_inv)) {
            if($total_butuh <= 0) break;

            $stok_batch = $inv['stok_sisa'];
            $pakai = ($stok_batch >= $total_butuh) ? $total_butuh : $stok_batch;
            
            mysqli_query($conn, "UPDATE tbl_inventory SET stok_sisa = stok_sisa - $pakai WHERE id_inventory = '{$inv['id_inventory']}'");
            
            mysqli_query($conn, "INSERT INTO tbl_kartu_stok (id_barang, tanggal, jenis_mutasi, qty, keterangan) 
                                 VALUES ('$id_bahan', '$tgl_sekarang', 'OUT', '$pakai', 'Produksi SPK-$id')");
            
            $total_butuh -= $pakai;
        }

        // --- UPDATE JUGA DI TBL_BARANG (Master Bahan Baku) ---
        mysqli_query($conn, "UPDATE tbl_barang SET stok = stok - $total_dipotong WHERE id_barang = '$id_bahan'");
    }

    // Tambah Stok Barang Jadi
    mysqli_query($conn, "UPDATE tbl_barang SET stok = stok + $qty_jadi WHERE id_barang = '$id_jadi'");
    mysqli_query($conn, "INSERT INTO tbl_kartu_stok (id_barang, tanggal, jenis_mutasi, qty, keterangan) 
                         VALUES ('$id_jadi', '$tgl_sekarang', 'IN', '$qty_jadi', 'Hasil Produksi SPK-$id')");

    mysqli_query($conn, "UPDATE tbl_produksi SET status = 'Selesai' WHERE id_produksi = '$id'");
    header("Location: produksi.php");
}
?>