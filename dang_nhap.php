<?php
/* Khởi tạo và kết nối */
require_once 'includes/xu_ly_logic.php';

/* Kiểm tra trạng thái đăng nhập */
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

/* Kiểm tra thông điệp từ các trang khác */
if (isset($_SESSION['error_message'])) {
    $error = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
if (isset($_SESSION['register_success'])) {
    $success = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}

/* Xử lý đăng nhập */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnLogin'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Vui lòng điền email và mật khẩu.';
    } else {
        $stmt = $pdo->prepare("SELECT id, ho_ten, mat_khau FROM tai_khoan_admin WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mat_khau'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['ho_ten'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Email hoặc mật khẩu không chính xác.';
        }
    }
}

/* Giao diện đăng nhập */
require_once 'includes/dau_trang.php';
?>

<section class="py-5 bg-light mt-5" style="min-height: 80vh;">
    <div class="container px-lg-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg overflow-hidden">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <div class="brand-icon d-inline-flex justify-content-center align-items-center mb-3 bg-primary text-white rounded-circle shadow" style="width:60px; height:60px; font-size:24px;">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <h2 class="fw-bold text-dark">Đăng nhập</h2>
                            <p class="text-muted">Chào mừng bạn quay lại với StaffFlow</p>
                        </div>

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success rounded-3">
                                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger rounded-3">
                                <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label fw-medium text-muted">Email đăng nhập</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="far fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="Email của bạn" required>
                                </div>
                            </div>

                            <!-- Mật khẩu -->
                            <div class="mb-4">
                                <label class="form-label fw-medium text-muted">Mật khẩu</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 py-2 shadow-none" placeholder="Nhập mật khẩu" required>
                                </div>
                            </div>

                            <button type="submit" name="btnLogin" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">Đăng Nhập</button>

                            <p class="text-center text-muted mb-0">Chưa có tài khoản? <a href="dang_ky.php" class="text-primary text-decoration-none fw-bold">Đăng ký ngay</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/cuoi_trang.php'; ?>
