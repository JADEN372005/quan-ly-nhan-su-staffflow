<?php
// === Khởi tạo và kết nối ===
require_once 'includes/ket_noi_db.php';
require_once 'includes/xu_ly_logic.php';

// Kiểm tra trạng thái đăng nhập
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// === Xử lý đăng ký tài khoản (POST) ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnRegister'])) {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($fullName) || empty($email) || empty($password)) {
        $error = 'Vui lòng điền đầy đủ thông tin.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Mật khẩu xác nhận không khớp.';
    } else {
        // Kiểm tra email đã tồn tại
        $stmt = $pdo->prepare("SELECT id FROM tai_khoan_admin WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn()) {
            $error = 'Email này đã được đăng ký!';
        } else {
            // Thêm admin mới
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = $pdo->prepare("INSERT INTO tai_khoan_admin (ho_ten, email, mat_khau) VALUES (?, ?, ?)");
            if ($stmtInsert->execute([$fullName, $email, $hashedPassword])) {
                $_SESSION['alert_message'] = 'Đăng ký tài khoản thành công! Bạn có thể đăng nhập ngay.';
                $_SESSION['alert_type'] = 'success';
                header('Location: dang_nhap.php');
                exit;
            } else {
                $error = 'Có lỗi xảy ra trong quá trình đăng ký.';
            }
        }
    }
}

// Gọi giao diện
require_once 'includes/dau_trang.php';
?>

<!-- Phần giao diện Đăng ký -->
<section class="py-5" style="min-height: 80vh; display: flex; align-items: center; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-sm-9">
                <div class="card border-0 shadow-lg rounded-4 glass-card">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="brand-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;">
                                <i class="fas fa-user-plus fs-3"></i>
                            </div>
                            <h2 class="fw-bold text-dark">Đăng Ký Tài Khoản</h2>
                            <p class="text-muted">Tạo tài khoản quản trị StaffFlow</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger rounded-3" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="dang_ky.php">
                            <div class="mb-3">
                                <label class="form-label fw-medium text-muted">Họ và Tên</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="text" name="full_name" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="Ví dụ: Nguyễn Văn A" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium text-muted">Email đăng nhập</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="admin@domain.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium text-muted">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="Nhập mật khẩu" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium text-muted">Xác nhận mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-shield-alt text-muted"></i></span>
                                    <input type="password" name="confirm_password" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="Nhập lại mật khẩu" required>
                                </div>
                            </div>

                            <button type="submit" name="btnRegister" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">Đăng Ký Tài Khoản</button>

                            <p class="text-center text-muted mb-0">Đã có tài khoản? <a href="dang_nhap.php" class="text-primary text-decoration-none fw-bold">Đăng nhập ngay</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/cuoi_trang.php';
?>
