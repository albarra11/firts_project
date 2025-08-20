<?php
session_start();
include 'config.php';

if (isset($_POST['nrp_email']) && isset($_POST['pass']))  {
    $nrp_email = $_POST['nrp_email'];
    $pass = $_POST['pass'];

    $sql = "SELECT * FROM users WHERE nrp_email='$nrp_email' AND password='$pass'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result)===1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'dosen') {
            header("Location: dosen/dashboard.php");
        } else {
            header("Location: mahasiswa/dashboard.php");
        }
        
        exit;
    }else {
        echo "<script>alert('Login gagal!'); window.location='login.php';</script>";
    }
}
?>