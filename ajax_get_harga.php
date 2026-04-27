<?php
require_once 'config/database.php';

if(isset($_POST['id_barang']) && isset($_POST['id_pelanggan'])) {
    $id_barang = $_POST['id_barang'];
    $id_pelanggan = $_POST['id_pelanggan'];

    // 1. Cek Level Pelanggan
    $q_pelanggan = mysqli_query($conn, "SELECT level_member FROM tbl_pelanggan WHERE id_pelanggan = '$id_pelanggan'");
    $pelanggan = mysqli_fetch_assoc($q_pelanggan);
    $level = isset($pelanggan['level_member']) ? $pelanggan['level_member'] : 'Retail'; 

    // 2. Ambil Harga Berjenjang
    $q_harga = mysqli_query($conn, "SELECT * FROM tbl_produk_harga WHERE id_barang = '$id_barang'");
    $harga_data = mysqli_fetch_assoc($q_harga);

    // 3. Ambil Sisa Stok Saat Ini (TAMBAHAN BARU)
    $q_stok = mysqli_query($conn, "SELECT stok FROM tbl_barang WHERE id_barang = '$id_barang'");
    $stok_data = mysqli_fetch_assoc($q_stok);
    $stok_saat_ini = isset($stok_data['stok']) ? $stok_data['stok'] : 0;

    $harga_final = 0;
    if ($level == 'Distributor') {
        $harga_final = $harga_data['harga_distributor'];
    } elseif ($level == 'Agen') {
        $harga_final = $harga_data['harga_agen'];
    } elseif ($level == 'Reseller') {
        $harga_final = $harga_data['harga_reseller'];
    } else {
        $harga_final = $harga_data['harga_retail'];
    }

    // Kembalikan data dalam format JSON
    echo json_encode([
        'status' => 'success',
        'level' => $level,
        'harga' => $harga_final,
        'stok' => $stok_saat_ini // Kirim data stok ke frontend
    ]);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak lengkap']);
}
?>