<?php
session_start();
include '../config.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT * FROM tugas ORDER BY deadline ASC";
$result = mysqli_query($conn, $query);

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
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
        <h3 class="mb-4">Tugas dari Dosen</h3>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Judul Tugas</th>
                    <th>Deskripsi</th>
                    <th class="wrap-text">Deadline</th>
                    <th>File Tugas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                date_default_timezone_set('Asia/Jakarta');
                $now = date("Y-m-d H:i:s");

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['matakuliah']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['judul']) . "</td>";

                        $short = substr($row['deskripsi'], 0, 50) . '...';
                        $id = $row['id'];
                        echo "<td>" .  htmlspecialchars($short) . "<br> <a href='detail_tugas.php?id=$id' style='font-size: 0.85rem;'>Lihat Selengkapnya</a> </td>";

                        if ($row['deadline'] < $now) {
                            echo "<td style='color:red;'>Lewat Deadline<br><small>" . date("d M Y H:i", strtotime($row['deadline'])) . "</small></td>";
                        } else {
                            echo "<td>" . date("d M Y H:i", strtotime($row['deadline'])) . "</td>";
                        }

                        if (!empty($row['file_tugas'])) {
                            echo "<td><a href='../tugas/" . htmlspecialchars($row['file_tugas']) . "' download class='btn-primary' style='padding:6px 12px; border-radius:5px; color:white;'>Download</a></td>";
                        } else {
                            echo "<td style='color: gray;'>Tidak ada file</td>";
                        }
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada tugas tersedia.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
