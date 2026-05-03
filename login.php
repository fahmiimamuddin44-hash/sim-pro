<?php 
session_start();
// Hubungkan dengan file database yang baru saja Anda kirim
include 'config/database.php'; 

// Jika sudah login, lempar kembali ke index
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    header("location:index.php");
    exit;
}

if(isset($_POST['btn_login'])){
    // Menggunakan $conn sesuai dengan file database.php Anda
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); 

    // Cek kecocokan data menggunakan variabel $conn
    $query = mysqli_query($conn, "SELECT * FROM tbl_users WHERE username='$username' AND password='$password'");
    
    if($query){
        $cek = mysqli_num_rows($query);

        if($cek > 0){
            $data = mysqli_fetch_assoc($query);

            // Deklarasi Session
            $_SESSION['id_user']     = $data['id_user'];
            $_SESSION['nama_lengkap']= $data['nama_lengkap'];
            $_SESSION['username']    = $data['username'];
            $_SESSION['role']        = $data['role'];
            $_SESSION['status']      = "login";

            header("location:index.php");
            exit;
        } else {
            header("location:login.php?pesan=gagal");
            exit;
        }
    } else {
        // Jika ada error pada query, akan dimunculkan di sini
        die("Query Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIM-PRO Pabrik</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="#"><b>SIM-PRO</b> Pabrik</a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan login untuk memulai sesi Anda</p>

            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert alert-danger text-center'>Login gagal! Username atau Password salah.</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert alert-success text-center'>Anda telah berhasil logout.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert alert-warning text-center'>Anda harus login terlebih dahulu!</div>";
                }
            }
            ?>

            <form action="login.php" method="post">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="username" placeholder="Username" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4">
                        <button type="submit" name="btn_login" class="btn btn-primary btn-block">Masuk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>