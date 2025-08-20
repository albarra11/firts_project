<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="text-center mb-4">Login</h3>
    <div class="col-md-4 mx-auto">
        <form action="proses_login.php" method="post">
            <div class="mb-3">
                <label class="form-label">Nrp/Email</label>
                <input type="text" name="nrp_email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pass" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </form>
    </div>
</div>
</body>
</html>
