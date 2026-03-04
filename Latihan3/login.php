<?php
session_start();

// Auto-login jika ada cookie id_user
if(!isset($_SESSION['login']) && isset($_COOKIE['id_user'])) {
    $id_user = $_COOKIE['id_user'];
    $key = hash('sha256', $id_user);

    // Cek apakah key cocok (verifikasi cookie)
    if(isset($_COOKIE['key']) && $_COOKIE['key'] === $key) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $id_user;
    }
}

// Jika sudah login, redirect ke halaman utama
if(isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Cafe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3e2723 0%, #5d4037 100%);
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            border: none;
            backdrop-filter: blur(10px);
        }

        .login-header {
            background: linear-gradient(135deg, #d7ccc8 0%, #bcaaa4 100%);
            padding: 30px;
            text-align: center;
            border-radius: 15px 15px 0 0;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: bold;
            color: #3e2723;
            margin: 0;
        }

        .login-icon {
            font-size: 50px;
            color: #5d4037;
            margin-bottom: 15px;
        }

        .login-body {
            padding: 40px;
            background: white;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            font-size: 14px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #d7ccc8;
            box-shadow: 0 0 0 0.2rem rgba(215, 204, 200, 0.25);
            outline: none;
        }

        .form-check {
            margin: 15px 0;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            border: 2px solid #d7ccc8;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #795548;
            border-color: #795548;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            background: linear-gradient(135deg, #795548 0%, #5d4037 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(121, 85, 72, 0.3);
            color: white;
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }

        .login-footer {
            text-align: center;
            padding: 20px;
            color: #888;
            font-size: 14px;
        }

        .login-footer a {
            color: #795548;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;
            background: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            color: #3e2723;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #f5f5f5;
        }

        .demo-credentials {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            font-size: 12px;
            margin-top: 15px;
            text-align: left;
        }

        .demo-credentials p {
            margin: 5px 0;
        }

        .demo-credentials strong {
            color: #795548;
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="card login-card">
        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </div>
            <h1>CafeHabib</h1>
        </div>

        <div class="login-body">
            <?php
            if(isset($_GET['error']) && $_GET['error'] === '1') {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                echo 'Username atau password salah!';
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                echo '</div>';
            }
            ?>

            <form action="controller/proses_login.php" method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label fw-600">Username</label>
                    <input type="text" class="form-control" name="username" id="username"
                           placeholder="Masukkan username" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-600">Password</label>
                    <input type="password" class="form-control" name="password" id="password"
                           placeholder="Masukkan password" required>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
