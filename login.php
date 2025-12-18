<?php
require_once 'config/database.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

// Jika sudah login
if (is_logged_in()) {
    if ($_SESSION['role'] == ROLE_ADMIN) {
        redirect('admin/index.php');
    } elseif ($_SESSION['role'] == ROLE_GURU) {
        redirect('guru/index.php');
    } else {
        redirect('siswa/index.php');
    }
}

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!$username || !$password) {
        $error = 'Username dan password harus diisi';
    } else {
        // Cari user
        $user = get_row("SELECT * FROM users WHERE username = '$username'");
        
        if ($user && verify_password($password, $user['password'])) {
            // Simpan ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect ke dashboard
            if ($user['role'] == ROLE_ADMIN) {
                redirect('admin/index.php');
            } elseif ($user['role'] == ROLE_GURU) {
                redirect('guru/index.php');
            } else {
                redirect('siswa/index.php');
            }
        } else {
            $error = 'Username atau password salah';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?php echo SCHOOL_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }
        .login-header p {
            color: #999;
            font-size: 14px;
        }
        .form-group label {
            color: #333;
            font-weight: 500;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 500;
            padding: 10px 20px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        .info-box {
            background: #f0f7ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }
        .info-box h6 {
            margin-bottom: 8px;
            color: #667eea;
            font-weight: 600;
        }
        .info-box p {
            margin: 3px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-graduation-cap" style="font-size: 40px; color: #667eea;"></i>
            <h1><?php echo SCHOOL_NAME; ?></h1>
            <p>Sistem Informasi Akademik</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-login btn-block">Login</button>
        </form>

        <hr class="my-4">

        <div class="info-box">
            <h6><i class="fas fa-info-circle"></i> Data untuk Testing</h6>
            <p><strong>Admin:</strong> admin / password</p>
            <p><strong>Guru:</strong> guru1 / password</p>
            <p><strong>Siswa:</strong> siswa1 / password</p>
        </div>
    </div>
</body>
</html>
