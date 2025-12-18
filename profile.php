<?php
require_once 'config/database.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Profile';

$user = get_user($_SESSION['user_id']);

if ($_SESSION['role'] == ROLE_GURU) {
    $profile = get_profile_guru($_SESSION['user_id']);
} elseif ($_SESSION['role'] == ROLE_SISWA) {
    $profile = get_profile_siswa($_SESSION['user_id']);
} else {
    $profile = null;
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
            <div class="col-md-8 mx-auto">
                <h2><i class="fas fa-user-circle"></i> <?php echo $page_title; ?></h2>
                <hr>
                
                <?php display_flash(); ?>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Akun</h5>
                        <table class="table">
                            <tr>
                                <td><strong>Username</strong></td>
                                <td><?php echo $user['username']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td><?php echo $user['email']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Role</strong></td>
                                <td><span class="badge badge-primary"><?php echo ucfirst($user['role']); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($profile): ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Informasi Pribadi</h5>
                            <table class="table">
                                <tr>
                                    <td><strong>Nama</strong></td>
                                    <td><?php echo $profile['nama']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Lahir</strong></td>
                                    <td><?php echo format_date($profile['tanggal_lahir']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin</strong></td>
                                    <td><?php echo $profile['jenis_kelamin']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td><?php echo $profile['alamat']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td><?php echo $profile['no_telepon']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body text-center">
                        <a href="change-password.php" class="btn btn-warning"><i class="fas fa-key"></i> Ubah Password</a>
                        <a href="logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
