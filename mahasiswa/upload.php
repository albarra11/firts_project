<?php
session_start();
include '../config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$id_mahasiswa = $_SESSION['id'];
$query = "SELECT * FROM tugas ORDER BY deadline ASC";
$result = mysqli_query($conn, $query);

$nama = $_SESSION['nama'] ?? 'Nama Pengguna';
$role = $_SESSION['role'] ?? 'Role';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Tugas</title>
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

        <a href="dashboard.php">Tugas dari Dosen</a>
        <a href="upload.php">Upload Jawaban</a>
        <a href="nilai.php">Nilai Saya</a>
        <a href="../logout.php">Logout</a>
    </div>
    <div class="content">
    <h2>Upload Jawaban</h2>
    <form action="proses_upload.php" method="POST" enctype="multipart/form-data" style="background:white; padding:20px; border-radius:10px; max-width:600px;">
        <div class="mb-3">
            <label for="tugas">Pilih Tugas</label><br>
            <select name="id_tugas" required style="width: 100%; padding: 8px; margin-bottom: 15px;">
                <option value="">-- Pilih Tugas --</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $row['id']; ?>"><?= $row['judul']; ?> (<?= $row['matakuliah']; ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="file_jawaban">File Jawaban</label><br>
            <input type="file" name="file_jawaban" required accept=".pdf,.doc,.docx,.zip" style="width: 100%; padding: 8px; margin-bottom: 15px;">
        </div>

        <button type="submit" class="btn-primary" style="padding: 10px 20px; color: white;">Upload</button>
    </form>
    </div>
</body>
</html>