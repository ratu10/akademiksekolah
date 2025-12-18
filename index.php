<?php
require_once 'config/database.php';
require_once 'config/constants.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Home';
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

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info" role="alert">
                    <h4 class="alert-heading">Selamat datang, <?php echo $_SESSION['username']; ?>!</h4>
                    <p>Anda login sebagai <strong><?php echo ucfirst($_SESSION['role']); ?></strong></p>
                </div>

                <?php if ($_SESSION['role'] == ROLE_ADMIN): ?>
                    <div class="row mt-4">
                        <div class="col-md-4 mb-4">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div>
                                            <i class="fas fa-users fa-3x text-primary"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5>Manajemen Siswa</h5>
                                            <a href="admin/siswa.php" class="btn btn-sm btn-primary">Kelola</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div>
                                            <i class="fas fa-chalkboard-user fa-3x text-success"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5>Manajemen Guru</h5>
                                            <a href="admin/guru.php" class="btn btn-sm btn-success">Kelola</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card border-left-warning">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div>
                                            <i class="fas fa-book fa-3x text-warning"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h5>Manajemen Mapel</h5>
                                            <a href="admin/mapel.php" class="btn btn-sm btn-warning">Kelola</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($_SESSION['role'] == ROLE_GURU): ?>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-list"></i> Input Nilai</h5>
                                    <p class="card-text">Masukkan nilai siswa untuk mata pelajaran Anda</p>
                                    <a href="guru/nilai.php" class="btn btn-primary">Buka</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-file-csv"></i> Laporan Nilai</h5>
                                    <p class="card-text">Lihat laporan nilai siswa</p>
                                    <a href="guru/laporan.php" class="btn btn-primary">Buka</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-graduation-cap"></i> Lihat Nilai</h5>
                                    <p class="card-text">Lihat nilai dan prestasi akademik Anda</p>
                                    <a href="siswa/nilai.php" class="btn btn-primary">Buka</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-calendar"></i> Absensi</h5>
                                    <p class="card-text">Lihat data absensi Anda</p>
                                    <a href="siswa/absensi.php" class="btn btn-primary">Buka</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
