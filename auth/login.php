<?php
session_start();
include('../config/koneksi.php');

if (isset($_SESSION['id_user'])) {
    header("Location: http://localhost/kuliah/pbl/admin/dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id']; // TAMBAHKAN INI
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <div class="login">

        <div class="login-container">
            <div class="login-box">
                <div class="login-header">
                    <h3>Login Admin</h3>
                </div>

                <div class="login-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="loginForm">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                                autofocus>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="password-wrapper">
                                <input type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    required>
                                <button type="button"
                                    class="password-toggle"
                                    onclick="togglePassword()">
                                    SHOW
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn-login">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.password-toggle');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'HIDE';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'SHOW';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn-login');
            btn.textContent = 'MEMPROSES...';
            // btn.disabled = true;
        });


        // Auto-hide error message after 5 seconds
        const alertBox = document.querySelector('.alert-danger');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.transition = 'opacity 0.3s';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 300);
            }, 5000);
        }
    </script>
</body>

</html>