<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="text-center mb-4">Daftar</h3>
        <div class="col-md-4 mx-auto">
        <form action="proses_regis.php" method="post">
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" name="role" required>
            <option value="" disabled selected>Pilih Role</option>
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">NRP / Email</label>
        <input type="text" name="nrp_email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="pass" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Daftar</button>
    Sudah punya akun? <a href="login.php">Login</a>
</form>

        </div>
    </div>
</body>
</html>


<?php



?>