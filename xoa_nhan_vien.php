<?php
// === Khởi tạo và kiểm tra quyền truy cập ===
require_once 'includes/ket_noi_db.php';
require_once 'includes/xu_ly_logic.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['alert_message'] = 'Vui lòng đăng nhập để thực hiện chức năng xóa.';
    $_SESSION['alert_type'] = 'danger';
    header('Location: dang_nhap.php');
    exit;
}

$nhan_vien_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($nhan_vien_id > 0) {
    try {
        // Lấy thông tin nhân viên để xóa ảnh tệp và hiển thị thông báo
        $stmt = $pdo->prepare("SELECT ho_ten, anh_dai_dien, email FROM nhan_vien WHERE id = ?");
        $stmt->execute([$nhan_vien_id]);
        $nhan_vien = $stmt->fetch();

        if ($nhan_vien) {
            // Xóa ảnh đại diện nếu thuộc thư mục uploads
            if (!empty($nhan_vien['anh_dai_dien']) && file_exists($nhan_vien['anh_dai_dien']) && strpos($nhan_vien['anh_dai_dien'], 'mock') === false && strpos($nhan_vien['anh_dai_dien'], 'http') === false) {
                @unlink($nhan_vien['anh_dai_dien']);
            }

            // Thực thi lệnh xóa (lich_su_luong_thuong sẽ tự động xóa theo khóa ngoại CASCADE)
            $stmtDelete = $pdo->prepare("DELETE FROM nhan_vien WHERE id = ?");
            $stmtDelete->execute([$nhan_vien_id]);

            $_SESSION['alert_message'] = "Đã xóa thành công nhân sự '<strong>" . htmlspecialchars($nhan_vien['ho_ten']) . "</strong>' cùng các dữ liệu liên quan.";
            $_SESSION['alert_type'] = "success";
        } else {
            $_SESSION['alert_message'] = "Nhân sự không tồn tại hoặc đã bị xóa trước đó.";
            $_SESSION['alert_type'] = "warning";
        }
    } catch (PDOException $e) {
        $_SESSION['alert_message'] = "Đã xảy ra lỗi khi xóa nhân sự: " . $e->getMessage();
        $_SESSION['alert_type'] = "danger";
    }
} else {
    $_SESSION['alert_message'] = "ID nhân sự không hợp lệ.";
    $_SESSION['alert_type'] = "danger";
}

header('Location: index.php');
exit;
