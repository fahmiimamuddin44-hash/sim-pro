<?php 
// Pengecekan session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}

require_once 'config/database.php';

// Memanggil Header & Sidebar
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-cogs"></i> Pengaturan Sistem</h1>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h5 class="card-title m-0">Konfigurasi Aplikasi</h5>
              </div>
              <div class="card-body text-center py-5">
                <i class="fas fa-tools fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Halaman Pengaturan Sedang Dalam Pengembangan</h4>
                <p class="text-muted">Nantinya Anda bisa menambahkan form untuk mengubah nama pabrik, logo, dan profil perusahaan di sini.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
    </div>
  <?php
// Memanggil file Footer
include 'views/layout/footer.php';
?>