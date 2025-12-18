<?php
require_once 'config/database.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Ubah Password';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$old_password || !$new_password || !$confirm_password) {
        $error = 'Semua field harus diisi';
    } elseif ($new_password != $confirm_password) {
        $error = 'Password baru dan konfirmasi tidak cocok';
    } else {
        $user = get_user($_SESSION['user_id']);
        
        if (!verify_password($old_password, $user['password'])) {
            $error = 'Password lama salah';
        } else {
            $new_hash = hash_password($new_password);
            if (execute("UPDATE users SET password = '$new_hash' WHERE id = " . $_SESSION['user_id'])) {
                flash('success', 'Password berhasil diubah');
                redirect('profile.php');
            } else {
                $error = 'Gagal mengubah password';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | <?php echo SCHOOL_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container mt-4 mb-4">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h2><i class="fas fa-key"></i> <?php echo $page_title; ?></h2>
                <hr>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php display_flash(); ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Password Lama</label>
                                <input type="password" class="form-control" name="old_password" required>
                                <small class="form-text text-muted">Masukkan password lama Anda</small>
                            </div>

                            <div class="form-group">
                                <label>Password Baru</label>
                                <input type="password" class="form-control" name="new_password" required>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>

                            <div class="form-group">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                                <small class="form-text text-muted">Ketik ulang password baru</small>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                                <a href="profile.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
