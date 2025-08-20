<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $nrp_email = $_POST['nrp_email'];
    $pass = $_POST['pass'];
    $role = $_POST['role'];

    $cek = "SELECT * FROM users WHERE nrp_email = '$nrp_email'";
    $result = mysqli_query($conn, $cek);
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Nrp/Email sudah digunakan!'); window.location='register.php';</script>";
    } else {
        $sql = "INSERT INTO users (nama, nrp_email, password, role) VALUES ('$username', '$nrp_email', '$pass', '$role')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_connect_error();
        }
    }
}
?>