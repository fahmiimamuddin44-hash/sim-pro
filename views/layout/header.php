<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIM-PRO | Pabrik Snack</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap']); ?>&background=0D8ABC&color=fff" class="user-image img-circle elevation-2" alt="User Image">
          <span class="d-none d-md-inline"><?= $_SESSION['nama_lengkap']; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <li class="user-header bg-primary">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama_lengkap']); ?>&background=fff&color=0D8ABC" class="img-circle elevation-2" alt="User Image">
            <p>
              <?= $_SESSION['nama_lengkap']; ?>
              <small>Role: <?= ucfirst($_SESSION['role']); ?></small>
            </p>
          </li>
          <li class="user-footer">
            <a href="profile.php" class="btn btn-default btn-flat"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php" class="btn btn-danger btn-flat float-right" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </li>
        </ul>
      </li>

    </ul>
  </nav>