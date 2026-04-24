<?php
// session_start();
// require_once 'config/database.php';

// Memanggil Header & Sidebar
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          
          <div class="col-lg-12">
            <div class="card card-primary card-outline">
              <div class="card-body">
                <h5 class="card-title">Selamat Datang di SIM-PRO</h5>
                <p class="card-text">
                  Silakan pilih menu di samping untuk memulai pengelolaan pabrik.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    </div>
  <?php
// Memanggil Footer
include 'views/layout/footer.php';
?>