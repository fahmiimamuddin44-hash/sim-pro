<?php
session_start();
require_once 'config/database.php';

if (isset($_POST['simpan_penjualan'])) {
    
    // Tangkap data Header
    $id_pelanggan = $_POST['id_pelanggan_final'];
    $grand_total  = $_POST['grand_total'];
    $tanggal      = date('Y-m-d');
    
    // Tangkap data Pembayaran (Hutang/Lunas)
    $jumlah_dibayar_input = $_POST['jumlah_dibayar'];
    
    if (empty($_POST['id_barang'])) {
        echo "<script>alert('Keranjang belanja masih kosong!'); window.history.back();</script>";
        exit();
    }

    // TANGKAP ARRAY DETAIL
    $id_barang_arr = $_POST['id_barang'];
    $harga_arr     = $_POST['harga'];
    $qty_arr       = $_POST['qty'];
    $subtotal_arr  = $_POST['subtotal'];

    // ====================================================================
    // VALIDASI KEAMANAN: CEK STOK SEMUA BARANG SEBELUM INSERT APAPUN
    // ====================================================================
    $jumlah_item = count($id_barang_arr);
    for ($i = 0; $i < $jumlah_item; $i++) {
        $cek_id_brg = $id_barang_arr[$i];
        $cek_qty = $qty_arr[$i];

        $q_cek_stok = mysqli_query($conn, "SELECT nama_barang, stok FROM tbl_barang WHERE id_barang = '$cek_id_brg'");
        $d_cek_stok = mysqli_fetch_assoc($q_cek_stok);

        if ($cek_qty > $d_cek_stok['stok']) {
            $nama_brg_err = $d_cek_stok['nama_barang'];
            $sisa_stok_err = $d_cek_stok['stok'];
            echo "<script>
                    alert('GAGAL DISIMPAN! Stok produk \"$nama_brg_err\" tidak mencukupi.\\nSisa stok: $sisa_stok_err, tapi Anda menjual: $cek_qty');
                    window.history.back();
                  </script>";
            exit(); // Hentikan proses simpan secara total
        }
    }
    // ====================================================================

    // LOGIKA STATUS PEMBAYARAN
    if ($jumlah_dibayar_input >= $grand_total) {
        $status_pembayaran = 'Lunas';
        $jumlah_dibayar_db = $grand_total; // Cegah uang kembalian masuk jadi kelebihan bayar di database
    } elseif ($jumlah_dibayar_input > 0) {
        $status_pembayaran = 'DP';
        $jumlah_dibayar_db = $jumlah_dibayar_input;
    } else {
        $status_pembayaran = 'Belum Bayar';
        $jumlah_dibayar_db = 0;
    }

    // Generate No Nota Otomatis
    $no_nota = "INV-" . date('YmdHis');

    // 1. SIMPAN KE TABEL HEADER (dengan kolom pembayaran)
    $query_header = "INSERT INTO tbl_penjualan (no_nota, id_pelanggan, tanggal, total_belanja, jumlah_dibayar, status_pembayaran) 
                     VALUES ('$no_nota', '$id_pelanggan', '$tanggal', '$grand_total', '$jumlah_dibayar_db', '$status_pembayaran')";
                     
    if (mysqli_query($conn, $query_header)) {
        $id_penjualan = mysqli_insert_id($conn);

        // 2. LOOPING UNTUK SIMPAN DETAIL & POTONG STOK
        for ($i = 0; $i < $jumlah_item; $i++) {
            $id_brg   = $id_barang_arr[$i];
            $harga    = $harga_arr[$i];
            $qty      = $qty_arr[$i];
            $subtotal = $subtotal_arr[$i];

            // A. Simpan Detail
            mysqli_query($conn, "INSERT INTO tbl_penjualan_detail (id_penjualan, id_barang, harga_satuan, qty, subtotal) 
                                 VALUES ('$id_penjualan', '$id_brg', '$harga', '$qty', '$subtotal')");

            // B. Potong stok
            mysqli_query($conn, "UPDATE tbl_barang SET stok = stok - $qty WHERE id_barang = '$id_brg'");

            // C. Kartu Stok
            mysqli_query($conn, "INSERT INTO tbl_kartu_stok (id_barang, tanggal, jenis_mutasi, qty, keterangan) 
                                 VALUES ('$id_brg', '$tanggal', 'OUT', '$qty', 'Penjualan - Nota: $no_nota')");
        }

        echo "<script>alert('Transaksi Berhasil! Status: $status_pembayaran'); window.location='penjualan_tambah.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan transaksi!'); window.history.back();</script>";
    }
} else {
    header("Location: penjualan_tambah.php");
    exit();
}
?>