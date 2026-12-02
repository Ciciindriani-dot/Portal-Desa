<?php
session_start();
include('../config/koneksi.php');

// Jika sudah login, redirect
if (isset($_SESSION['id_user'])) {
    header("Location: http://localhost/kuliah/pbl/admin/dashboard.php");
    exit;
}

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    // Cek username sudah ada/belum
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } elseif ($password1 !== $password2) {
        $error = "Konfirmasi password tidak sama!";
    } else {
        // Hash password
        $hashed = password_hash($password1, PASSWORD_DEFAULT);

        // Insert user role = user
        $query = "INSERT INTO users (username, password, role) 
                  VALUES ('$username', '$hashed', 'user')";
        $success = mysqli_query($conn, $query);

        if ($success) {
            $success_msg = "Akun berhasil dibuat! Silahkan login.";
        } else {
            $error = "Terjadi kesalahan saat menyimpan data!";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>

    <div class="login">
        <div class="login-container">
            <div class="login-box">
                <div class="login-header">
                    <h3>Register User</h3>
                </div>

                <div class="login-body">

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <?php if (isset($success_msg)): ?>
                        <div class="alert alert-success"><?= $success_msg ?></div>
                    <?php endif; ?>

                    <form method="POST" id="registerForm">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password1">Password</label>
                            <input type="password"
                                id="password1"
                                name="password1"
                                class="form-control"
                                placeholder="Masukkan password"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password2">Konfirmasi Password</label>
                            <input type="password"
                                id="password2"
                                name="password2"
                                class="form-control"
                                placeholder="Ulangi password"
                                required>
                        </div>

                        <button type="submit" name="register" class="btn-login">
                            Register
                        </button>
                    </form>
                </div>

                <div class="login-footer">
                    <a href="login.php">Sudah punya akun? Login</a>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Loading text
        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = this.querySelector('.btn-login');
            btn.textContent = 'MEMPROSES...';
        });

        // Auto hide alert
        const alertBox = document.querySelector('.alert-danger, .alert-success');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.transition = 'opacity .3s';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 300);
            }, 4000);
        }
    </script>

</body>

</html>