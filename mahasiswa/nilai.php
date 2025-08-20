<?php
session_start();
include '../config.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama'] ?? 'Nama Pengguna';
$role = $_SESSION['role'] ?? 'Role';

$id_mahasiswa = $_SESSION['id'];

$query = "
SELECT 
    tugas.judul,
    tugas.matakuliah,
    tugas.deadline,
    jawaban.file_jawaban,
    jawaban.uploaded_at,
    nilai.nilai,
    nilai.komentar
FROM jawaban
JOIN tugas ON jawaban.id_tugas = tugas.id
LEFT JOIN nilai ON jawaban.id = nilai.id_jawaban
WHERE jawaban.id_mahasiswa = '$id_mahasiswa'
ORDER BY jawaban.uploaded_at DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Nilai</title>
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
    <h2>Nilai Tugas Anda</h2>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Mata Kuliah</th>
                <th>Judul Tugas</th>
                <th>Deadline</th>
                <th>Upload</th>
                <th>Nilai</th>
                <th>Komentar</th>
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

                    echo "<td>" . date("d M Y H:i", strtotime($row['deadline'])) . "</td>";
                    echo "<td>" . date("d M Y H:i", strtotime($row['uploaded_at'])) . "</td>";

                    if ($row['nilai'] !== null) {
                        echo "<td>" . htmlspecialchars($row['nilai']) . "</td>";
                    } else {
                        echo "<td><span style='color: gray;'>Belum dinilai</span></td>";
                    }

                    if ($row['komentar'] !== null) {
                        echo "<td>" . htmlspecialchars($row['komentar']) . "</td>";
                    } else {
                        echo "<td>-</td>";
                    }

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align: center;'>Belum ada jawaban yang dinilai.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>