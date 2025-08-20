<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-person-circle"></i>
            <div class="username"><?= htmlspecialchars($nama) ?></div>
            <div class="role"><?= htmlspecialchars($role) ?></div>
        </div>

        <a href="dashboard.php">Upload Tugas</a>
        <a href="daftar_jawaban.php">Daftar Mahasiswa</a>
        <a href="../logout.php">Logout</a>
    </div>
    <div class="content">
    <h2>Upload Tugas Baru</h2>
    <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="matakuliah">Mata Kuliah</label><br>
            <input type="text" name="matakuliah" id="matakuliah" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="judul">Judul Tugas</label><br>
            <input type="text" name="judul" id="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi">Deskripsi</label><br>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="deadline">Deadline</label><br>
            <input type="datetime-local" name="deadline" id="deadline" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="file_tugas">File Tugas</label><br>
            <input type="file" name="file_tugas" id="file_tugas" class="form-control" accept=".pdf,.doc,.docx"  >
        </div>
        <button type="submit" class="btn-primary" style="padding: 10px 20px; border-radius: 5px; color: white;">Upload</button>
        <a href="dashboard.php" style="margin-left: 10px; text-decoration: none;">Kembali</a>
    </form>
</div>
</body>
</html>