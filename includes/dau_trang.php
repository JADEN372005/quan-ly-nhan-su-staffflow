<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StaffFlow - Hệ thống Quản lý Nhân sự</title>
    <meta name="description" content="Hệ thống quản trị và điều hành nhân sự cao cấp StaffFlow - Quản lý nhân viên, lương thưởng, KPI hiệu quả.">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
// Hiển thị alert từ session nếu có
if (!empty($alertMessage)): ?>
<div class="position-fixed top-0 start-50 translate-middle-x pt-4" style="z-index: 9999; min-width: 400px;">
    <div class="alert alert-<?= $alertType ?> alert-dismissible fade show shadow rounded-3" role="alert">
        <?= $alertMessage ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endif; ?>

<!-- ================================================================
    THANH ĐIỀU HƯỚNG (NAVIGATION BAR)
================================================================ -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass-nav py-3">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-dark" href="index.php">
            <div class="brand-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                <i class="fas fa-users-cog"></i>
            </div>
            <span style="font-family: 'Outfit', sans-serif; letter-spacing: -0.5px;">StaffFlow</span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3 fw-medium">
                <li class="nav-item">
                    <a class="nav-link text-dark nav-hover px-3 rounded-pill" href="index.php#home"><i class="fas fa-home me-1"></i> Trang chủ</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark nav-hover px-3 rounded-pill" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-building me-1"></i> Phòng ban
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-4 mt-2">
                        <li><a class="dropdown-item py-2" href="phong_ban.php?category=all">Tất cả</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php foreach($phong_ban as $ma => $ten): 
                            if ($ma == 'all') continue; ?>
                            <li><a class="dropdown-item py-2" href="phong_ban.php?category=<?= $ma ?>"><?= $ten ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-warning btn-sm rounded-pill px-3 me-2" href="lich_su_chi_tra.php">
                            <i class="fas fa-history me-1"></i> Lịch sử chi trả
                        </a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0 ms-lg-2">
                        <a class="btn btn-primary rounded-pill px-4 fw-medium btn-create-camp shadow-sm" href="them_nhan_vien.php"><i class="fas fa-user-plus me-1"></i> Thêm nhân sự</a>
                    </li>
                    <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0">
                        <a class="nav-link dropdown-toggle text-dark d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                                <i class="fas fa-user-shield text-dark" style="font-size:16px;"></i>
                            </div>
                            <span class="fw-bold"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                            <li><a class="dropdown-item py-2 text-danger fw-bold" href="dang_xuat.php"><i class="fas fa-sign-out-alt me-2 w-20px text-center"></i>Đăng xuất</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-4 mt-3 mt-lg-0 d-flex gap-2">
                        <a class="btn btn-outline-primary rounded-pill px-4 fw-medium bg-white" href="dang_nhap.php">Đăng nhập</a>
                        <a class="btn btn-primary rounded-pill px-4 fw-medium" href="dang_ky.php">Đăng ký</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>