<?php 
// Pengecekan session yang aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}

require_once 'config/database.php';

// Ambil data detail user dari database berdasarkan id_user di session
$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($conn, "SELECT * FROM tbl_users WHERE id_user = '$id_user'");
$user_data = mysqli_fetch_assoc($query_user);

// Memanggil Header & Sidebar
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-user-circle"></i> Profil Pengguna</h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        
        <div class="row">
          <div class="col-md-5">
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                       src="https://ui-avatars.com/api/?name=<?= urlencode($user_data['nama_lengkap']); ?>&background=0D8ABC&color=fff&size=128"
                       alt="User profile picture">
                </div>

                <h3 class="profile-username text-center"><?= htmlspecialchars($user_data['nama_lengkap']); ?></h3>
                <p class="text-muted text-center"><?= ucfirst(htmlspecialchars($user_data['role'])); ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Username</b> <a class="float-right"><?= htmlspecialchars($user_data['username']); ?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Hak Akses</b> <a class="float-right text-uppercase"><?= htmlspecialchars($user_data['role']); ?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Status Akun</b> <a class="float-right"><span class="badge badge-success">Aktif / Online</span></a>
                  </li>
                </ul>

              </div>
            </div>
          </div>
          
          <div class="col-md-7">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#about" data-toggle="tab">Informasi Sistem</a></li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="about">
                    <strong><i class="fas fa-book mr-1"></i> Sistem SIM-PRO</strong>
                    <p class="text-muted">
                      Anda saat ini login sebagai <b><?= ucfirst(htmlspecialchars($user_data['role'])); ?></b>. Pastikan untuk selalu menjaga kerahasiaan *password* Anda. Jika ada aktivitas yang mencurigakan, segera lapor ke Administrator utama.
                    </p>
                    <hr>
                    <strong><i class="fas fa-shield-alt mr-1"></i> Keamanan Sesi</strong>
                    <p class="text-muted">ID Sesi Anda saat ini terenkripsi dan dijaga oleh server. Jangan lupa untuk selalu klik <b>Logout</b> jika Anda akan meninggalkan perangkat (komputer/laptop) ini.</p>
                  </div>
                </div>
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