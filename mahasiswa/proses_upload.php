<?php
session_start();
require '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

$id_tugas     = $_POST['id_tugas'];
$id_mahasiswa = $_SESSION['id'];
$uploaded_at  = date("Y-m-d H:i:s");

$file       = $_FILES['file_jawaban'];
$nama_file  = time() . "_" . basename($file['name']);
$target_dir = "jawaban/";
$target     = $target_dir . $nama_file;

if (move_uploaded_file($file['tmp_name'], $target)) {
    $query = "INSERT INTO jawaban (id_tugas, id_mahasiswa, file_jawaban, uploaded_at)
              VALUES ('$id_tugas', '$id_mahasiswa', '$nama_file', '$uploaded_at')";

    if (mysqli_query($conn, $query)) {
        header("Location: upload.php?pesan=sukses");
        exit();
    } else {
        echo "Gagal menyimpan ke database: " . mysqli_error($conn);
    }
} else {
    echo "Gagal mengupload file.";
}
?>
