<?php
require_once 'config/database.php';

// Fungsi bantuan untuk konversi satuan otomatis (Display Only)
function formatSatuanCerdas($nilai, $satuan) {
    $satuanLower = strtolower($satuan);
    
    // Logika Gram ke KG
    if ($satuanLower == 'gram' || $satuanLower == 'gr') {
        if ($nilai >= 1000) {
            $hasil = $nilai / 1000;
            // Menghilangkan angka .00 jika hasilnya bulat (contoh: 1.00 jadi 1)
            $angkaFormat = ($hasil == (int)$hasil) ? (int)$hasil : number_format($hasil, 2, ',', '.');
            return $angkaFormat . " kg";
        }
    }
    
    // Jika satuan lain (Pcs, Ml, dll) atau Gram di bawah 1000, tampilkan biasa
    $angkaFormat = ($nilai == (int)$nilai) ? (int)$nilai : number_format($nilai, 2, ',', '.');
    return $angkaFormat . " " . $satuan;
}

$id_barang_jadi = $_POST['id_barang'];
$qty_rencana = $_POST['qty'];

// Ambil info produk jadi
$sql_info = "SELECT nama_barang, satuan FROM tbl_barang WHERE id_barang = '$id_barang_jadi'";
$res_info = mysqli_query($conn, $sql_info);
$data_info = mysqli_fetch_assoc($res_info);
$satuan_jadi = $data_info['satuan'];

// Ambil data resep (BOM)
$sql = "SELECT bom.qty_dibutuhkan, b.nama_barang AS nama_bahan, b.satuan AS satuan_bahan 
        FROM tbl_bom bom 
        JOIN tbl_barang b ON bom.id_bahan_baku = b.id_barang 
        WHERE bom.id_barang_jadi = '$id_barang_jadi'";
        
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) > 0) {
    echo "<h5 class='mt-3'><i class='fas fa-mortar-pestle'></i> Kebutuhan Bahan untuk <strong>$qty_rencana $satuan_jadi</strong>:</h5>";
    echo "<table class='table table-bordered table-striped'>";
    echo "<thead class='bg-info text-white'>
            <tr>
                <th>Bahan Baku</th>
                <th>Takaran Resep (Per $satuan_jadi)</th>
                <th>Total Kebutuhan Produksi</th>
            </tr>
          </thead>
          <tbody>";
    
    while($row = mysqli_fetch_assoc($res)) {
        $resep_asli = $row['qty_dibutuhkan'];
        $total_asli = $row['qty_dibutuhkan'] * $qty_rencana;
        $satuan_bahan = $row['satuan_bahan'];
        
        echo "<tr>
                <td>{$row['nama_bahan']}</td>
                <td>" . formatSatuanCerdas($resep_asli, $satuan_bahan) . "</td>
                <td><strong class='text-danger'>" . formatSatuanCerdas($total_asli, $satuan_bahan) . "</strong></td>
              </tr>";
    }
    echo "</tbody></table>";
    echo "<p class='text-muted small'>*Data di atas adalah pembulatan tampilan untuk memudahkan pembacaan.</p>";
} else {
    echo "<div class='alert alert-warning mt-3'>Resep belum diatur untuk produk ini.</div>";
}
?>