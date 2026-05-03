<?php 
// Pengecekan session yang aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}

require_once 'config/database.php';

// Memanggil Header & Sidebar
include 'views/layout/header.php';
include 'views/layout/sidebar.php';

// ==========================================
// 1. QUERY UNTUK KOTAK RINGKASAN (SMALL BOX)
// ==========================================

// Omzet Bulan Ini
$q_omzet = mysqli_query($conn, "SELECT SUM(total_belanja) as total FROM tbl_penjualan WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())");
$d_omzet = mysqli_fetch_assoc($q_omzet);
$omzet_bulan_ini = $d_omzet['total'] ? $d_omzet['total'] : 0;

// Produksi Hari Ini 
$q_produksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_produksi WHERE DATE(tgl_produksi) = CURRENT_DATE()");
$d_produksi = mysqli_fetch_assoc($q_produksi);
$total_produksi_hari_ini = $d_produksi['total'] ? $d_produksi['total'] : 0;

// Stok Menipis (MENGGUNAKAN KOLOM stok_min)
$q_stok = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_barang WHERE stok <= stok_min");
$d_stok = mysqli_fetch_assoc($q_stok);
$jml_stok_menipis = $d_stok['total'] ? $d_stok['total'] : 0;

// Barang Mendekati Expired (< 30 Hari) 
$q_exp = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_inventory WHERE DATEDIFF(expired_date, CURRENT_DATE()) <= 30 AND DATEDIFF(expired_date, CURRENT_DATE()) >= 0");
$d_exp = mysqli_fetch_assoc($q_exp);
$jml_barang_expired = $d_exp['total'] ? $d_exp['total'] : 0;


// ==========================================
// 2. QUERY UNTUK GRAFIK (CHARTS)
// ==========================================

// A. Grafik Trend Penjualan (7 Hari Terakhir)
$label_bar = [];
$data_bar = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl_loop = date('Y-m-d', strtotime("-$i days"));
    $label_bar[] = date('d M', strtotime($tgl_loop)); 
    
    $q_chart_bar = mysqli_query($conn, "SELECT SUM(total_belanja) as total FROM tbl_penjualan WHERE DATE(tanggal) = '$tgl_loop'");
    $res_bar = mysqli_fetch_assoc($q_chart_bar);
    $data_bar[] = $res_bar['total'] ? (int)$res_bar['total'] : 0;
}

// B. Grafik Komposisi Stok (Pie Chart)
$label_pie = [];
$data_pie = [];
$q_pie = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(b.id_barang) as jml_item FROM tbl_barang b JOIN tbl_kategori k ON b.id_kategori = k.id_kategori GROUP BY b.id_kategori");

if($q_pie){
    while($row_pie = mysqli_fetch_assoc($q_pie)) {
        $label_pie[] = $row_pie['nama_kategori'];
        $data_pie[] = (int)$row_pie['jml_item'];
    }
}


// ==========================================
// 3. QUERY UNTUK TABEL RINCIAN
// ==========================================
// Tabel Stok
$list_stok = mysqli_query($conn, "SELECT nama_barang, stok, stok_min, satuan FROM tbl_barang WHERE stok <= stok_min LIMIT 5");

// Tabel Expired (SUDAH DI-JOIN DENGAN tbl_barang)
$list_exp = mysqli_query($conn, "SELECT b.nama_barang, i.expired_date, DATEDIFF(i.expired_date, CURRENT_DATE()) as sisa_hari 
                                 FROM tbl_inventory i 
                                 JOIN tbl_barang b ON i.id_barang = b.id_barang 
                                 WHERE DATEDIFF(i.expired_date, CURRENT_DATE()) <= 30 AND DATEDIFF(i.expired_date, CURRENT_DATE()) >= 0 
                                 ORDER BY sisa_hari ASC LIMIT 5");

?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-tachometer-alt"></i> Dashboard Ringkasan</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp <?= number_format($omzet_bulan_ini, 0, ',', '.'); ?></h3>
                        <p>Omzet Bulan Ini</p>
                    </div>
                    <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                    <a href="penjualan.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total_produksi_hari_ini; ?><sup style="font-size: 20px"> WO</sup></h3>
                        <p>Produksi Hari Ini</p>
                    </div>
                    <div class="icon"><i class="fas fa-cogs"></i></div>
                    <a href="produksi.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $jml_stok_menipis; ?><sup style="font-size: 20px"> Item</sup></h3>
                        <p>Stok Menipis</p>
                    </div>
                    <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <a href="#tabel-stok" class="small-box-footer">Cek Stok <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $jml_barang_expired; ?><sup style="font-size: 20px"> Batch</sup></h3>
                        <p>Mendekati Expired</p>
                    </div>
                    <div class="icon"><i class="fas fa-calendar-times"></i></div>
                    <a href="#tabel-expired" class="small-box-footer">Cek Gudang <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Trend Penjualan (7 Hari Terakhir)</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-pie"></i> Komposisi Stok Gudang</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="pieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6" id="tabel-stok">
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-exclamation-circle text-warning"></i> Detail Stok Menipis</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr><th>Nama Barang / Bahan</th><th>Sisa Stok</th><th>Batas Minimal</th></tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($list_stok) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($list_stok)): ?>
                                    <tr>
                                        <td class="px-3"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                        <td class="text-danger font-weight-bold"><?= number_format($row['stok'],0,',','.'); ?> <?= $row['satuan']; ?></td>
                                        <td><?= number_format($row['stok_min'],0,',','.'); ?> <?= $row['satuan']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-3"><i>Semua stok aman</i></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="tabel-expired">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-skull-crossbones text-danger"></i> Mendekati Expired (< 30 Hari)</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr><th>Nama Barang / Batch</th><th>Tgl Expired</th><th>Sisa Hari</th></tr>
                            </thead>
                            <tbody>
                                <?php if($list_exp && mysqli_num_rows($list_exp) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($list_exp)): ?>
                                    <tr>
                                        <td class="px-3"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['expired_date'])); ?></td>
                                        <td><span class="badge badge-danger"><?= $row['sisa_hari']; ?> Hari</span></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-3"><i>Gudang aman, tidak ada barang expired terdekat</i></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

      </div>
    </div>
  </div>

<?php
include 'views/layout/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  $(function () {
    /* =========================================
       1. BAR CHART (Trend Penjualan 7 Hari)
       ========================================= */
    var barChartCanvas = $('#barChart').get(0).getContext('2d')
    var barChartData = {
      labels  : <?= json_encode($label_bar); ?>,
      datasets: [
        {
          label               : 'Omzet (Rp)',
          backgroundColor     : '#28a745',
          borderColor         : '#28a745',
          pointRadius         : false,
          pointColor          : '#28a745',
          pointStrokeColor    : '#c1c7d1',
          pointHighlightFill  : '#fff',
          pointHighlightStroke: '#28a745',
          data                : <?= json_encode($data_bar); ?>
        }
      ]
    }
    var barChartOptions = {
      responsive              : true,
      maintainAspectRatio     : false,
      datasetFill             : false
    }

    new Chart(barChartCanvas, {
      type: 'bar',
      data: barChartData,
      options: barChartOptions
    })

    /* =========================================
       2. PIE CHART (Komposisi Stok Gudang)
       ========================================= */
    var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
    var pieData        = {
      labels: <?= json_encode($label_pie); ?>,
      datasets: [
        {
          data: <?= json_encode($data_pie); ?>,
          backgroundColor : ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'],
        }
      ]
    }
    var pieOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }

    new Chart(pieChartCanvas, {
      type: 'pie',
      data: pieData,
      options: pieOptions
    })
  })
</script>