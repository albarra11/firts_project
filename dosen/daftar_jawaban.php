<?php
session_start();
include '../config.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'dosen') {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama']; 
$role = $_SESSION['role'];

$query = "
SELECT 
    jawaban.id AS id_jawaban,
    tugas.judul,
    users.nama AS nama_mahasiswa,
    jawaban.file_jawaban,
    jawaban.uploaded_at,
    nilai.nilai,
    nilai.komentar
FROM jawaban
JOIN tugas ON jawaban.id_tugas = tugas.id
JOIN users ON jawaban.id_mahasiswa = users.id
LEFT JOIN nilai ON jawaban.id = nilai.id_jawaban
ORDER BY jawaban.uploaded_at DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jawaban Mahasiswa</title>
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
        <a href="nilai.php">Daftar Mahasiswa</a>
        <a href="../logout.php">Logout</a>
    </div>
    <div class="content">
    <h2>Daftar Jawaban Mahasiswa</h2>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Tugas</th>
                <th>Mahasiswa</th>
                <th>File Jawaban</th>
                <th>Upload</th>
                <th>Nilai</th>
                <th>Komentar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_mahasiswa']) . "</td>";

                echo "<td><a href='../mahasiswa/jawaban/" . htmlspecialchars($row['file_jawaban']) . "' download class='btn-primary' style='padding:6px 12px; border-radius:5px; color:white;'>Download</a></td>";
                echo "<td>" . date("d M Y H:i", strtotime($row['uploaded_at'])) . "</td>";

                echo "<form action='proses_nilai.php' method='POST'>";
                echo "<td><input type='number' name='nilai' min='0' max='100' value='" . htmlspecialchars($row['nilai']) . "' style='width: 60px;' required></td>";
                echo "<td><input type='text' name='komentar' value='" . htmlspecialchars($row['komentar']) . "' style='width: 150px;'></td>";
                echo "<td>
                       <input type='hidden' name='id_jawaban' value='" . $row['id_jawaban'] . "'>
                        <button type='submit' class='btn-primary' style='padding: 6px 12px; border-radius: 5px; color: white;'>Simpan</button>
                    </td>";
                echo "</form>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align: center;'>Belum ada jawaban mahasiswa.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    </div>
</body>
</html>