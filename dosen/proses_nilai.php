<?php
session_start();
require '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dosen') {
    header('Location: ../login.php');
    exit();
}

$id_jawaban = $_POST['id_jawaban'];
$nilai      = $_POST['nilai'];
$komentar   = $_POST['komentar'];

$cek = mysqli_query($conn, "SELECT * FROM nilai WHERE id_jawaban = '$id_jawaban'");
$now = date("Y-m-d H:i:s");

if (mysqli_num_rows($cek) > 0) {
    $query = "UPDATE nilai SET nilai = '$nilai', komentar = '$komentar', updated_at = '$now' WHERE id_jawaban = '$id_jawaban'";
} else {
    $query = "INSERT INTO nilai (id_jawaban, nilai, komentar, updated_at) VALUES ('$id_jawaban', '$nilai', '$komentar', '$now')";
}

if (mysqli_query($conn, $query)) {
    header("Location: daftar_jawaban.php");
    exit();
} else {
    echo "Gagal menyimpan nilai: " . mysqli_error($conn);
}
?>
