<?php
session_start();
require '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Tugas tidak ditemukan.";
    exit;
}

$id_tugas = $_GET['id'];
$query = "SELECT * FROM tugas WHERE id = '$id_tugas'";
$result = mysqli_query($conn, $query);

$nama = $_SESSION['nama']; 
$role = $_SESSION['role'];

if (mysqli_num_rows($result) != 1) {
    echo "Tugas tidak ditemukan.";
    exit;
}

$tugas = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas</title>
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
        <h2>Detail Tugas</h2>
        <div style="background: white; padding: 20px; border-radius: 10px; max-width: 800px;">
            <p><strong>Mata Kuliah:</strong> <?= htmlspecialchars($tugas['matakuliah']); ?></p>
            <p><strong>Judul Tugas:</strong> <?= htmlspecialchars($tugas['judul']); ?></p>
            <p><strong>Deadline:</strong> <?= date("d M Y H:i", strtotime($tugas['deadline'])); ?></p>
            <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($tugas['deskripsi'])); ?></p>
            <p><strong>File Tugas:</strong><br>
            <?php if (!empty($tugas['file_tugas'])): ?>
                <a href="../tugas/<?= htmlspecialchars($tugas['file_tugas']); ?>" download class="btn-primary" style="padding: 6px 12px; border-radius: 5px; color: white;">
                    Download
                </a>
            <?php else: ?>
            <span style="color: gray;">Tidak ada file yang dilampirkan.</span>
            <?php endif; ?>
            </p>
            <a href="dashboard.php" style="text-decoration: none;">← Kembali ke daftar tugas</a>
        </div>
    </div>  
</body>
</html>