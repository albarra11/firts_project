<?php
session_start();
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matakuliah  = mysqli_real_escape_string($conn, $_POST['matakuliah']);
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $deadline    = $_POST['deadline'];
    $created_at  = date("Y-m-d H:i:s");

    $dosen_id = $_SESSION['id'];

    if (!empty($_FILES['file_tugas']['name'])) {
    $file       = $_FILES['file_tugas'];
    $nama_file  = time() . "_" . basename($file['name']);
    $target_dir = "../tugas/";
    $target_file = $target_dir . $nama_file;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        $query = "INSERT INTO tugas (matakuliah, judul, deskripsi, file_tugas, id_dosen, deadline, created_at) 
                  VALUES ('$matakuliah', '$judul', '$deskripsi', '$nama_file', '$dosen_id', '$deadline', '$created_at')";
    } else {
        echo "Upload file gagal.";
        exit();
    }
    } else {
        $query = "INSERT INTO tugas (matakuliah, judul, deskripsi, file_tugas, id_dosen, deadline, created_at) 
                  VALUES ('$matakuliah', '$judul', '$deskripsi', '', '$dosen_id', '$deadline', '$created_at')";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php?pesan=sukses_upload");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
