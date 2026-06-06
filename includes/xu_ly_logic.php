<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bảo vệ trang: chỉ cho phép truy cập khi đã đăng nhập
$current_page = basename($_SERVER['PHP_SELF']);
if (!in_array($current_page, ['dang_nhap.php', 'dang_ky.php', 'khoi_tao_db.php'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: dang_nhap.php');
        exit;
    }
}

require_once __DIR__ . '/du_lieu.php';

// Tính toán thống kê tổng quan
$tong_luong_thuong_he_thong = 0;
$tong_so_lan_chi_tra_he_thong = 0;
$tong_so_nhan_vien_he_thong = 0;

try {
    $tong_luong_thuong_he_thong   = $pdo->query("SELECT SUM(so_tien) FROM lich_su_luong_thuong")->fetchColumn() ?: 0;
    $tong_so_lan_chi_tra_he_thong = $pdo->query("SELECT COUNT(*) FROM lich_su_luong_thuong")->fetchColumn() ?: 0;
    $tong_so_nhan_vien_he_thong   = $pdo->query("SELECT COUNT(*) FROM nhan_vien")->fetchColumn() ?: 0;
} catch (PDOException $e) {
    // Ghi log lỗi nếu cần
}

// Đọc alert message từ session
$alertMessage = '';
if (isset($_SESSION['alert_message'])) {
    $alertMessage = $_SESSION['alert_message'];
    unset($_SESSION['alert_message']);
}
$alertType = '';
if (isset($_SESSION['alert_type'])) {
    $alertType = $_SESSION['alert_type'];
    unset($_SESSION['alert_type']);
}

// Xử lý form Chi trả Lương/Thưởng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnChiTra'])) {
    $soTien = floatval(str_replace(['.', ','], '', $_POST['soTienChiTra']));
    $ghiChu = htmlspecialchars(trim($_POST['ghiChuChiTra'] ?? ''));
    $nhanVienId = intval($_POST['nhanVienId']);
    $anDanh = isset($_POST['anDanh']) ? 1 : 0;
    
    if ($soTien <= 0) {
        $alertMessage = "Số tiền chi trả không hợp lệ.";
        $alertType    = "danger";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insert history
            $stmt = $pdo->prepare("INSERT INTO lich_su_luong_thuong (nhan_vien_id, admin_id, ten_admin_thuc_hien, so_tien, ghi_chu, chi_tra_tu_dong, ngay_giao_dich) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $adminName = $anDanh ? "Hệ thống tự động" : ($_SESSION['user_name'] ?? 'Admin');
            $adminId = $_SESSION['user_id'] ?? null;
            $stmt->execute([$nhanVienId, $adminId, $adminName, $soTien, $ghiChu, $anDanh]);
            
            // Update employee stats
            $stmtUpdate = $pdo->prepare("UPDATE nhan_vien SET tong_luong_thuong_da_nhan = tong_luong_thuong_da_nhan + ?, so_lan_nhan_luong_thuong = so_lan_nhan_luong_thuong + 1 WHERE id = ?");
            $stmtUpdate->execute([$soTien, $nhanVienId]);
            
            $pdo->commit();
            
            $alertMessage = "Chi trả thành công " . formatVND($soTien) . "!";
            $alertType    = "success";

            $_SESSION['alert_message'] = $alertMessage;
            $_SESSION['alert_type']    = $alertType;

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit();
        } catch (PDOException $e) {
            $alertMessage = "Lỗi hệ thống: " . $e->getMessage();
            $alertType    = "danger";
        }
    }
}

// Lấy danh sách chi trả gần đây
$danh_sach_chi_tra_gan_day = [];
try {
    $stmtRecent = $pdo->query("
        SELECT COALESCE(u.ho_ten, l.ten_admin_thuc_hien) as ten_nguoi_gui,
               l.so_tien, nv.ho_ten as ten_nhan_vien,
               l.ghi_chu, l.ngay_giao_dich as thoi_gian, l.chi_tra_tu_dong
        FROM lich_su_luong_thuong l
        JOIN nhan_vien nv ON l.nhan_vien_id = nv.id
        LEFT JOIN tai_khoan_admin u ON l.admin_id = u.id
        ORDER BY l.ngay_giao_dich DESC
        LIMIT 4
    ");
    $danh_sach_chi_tra_gan_day = $stmtRecent->fetchAll();
    foreach ($danh_sach_chi_tra_gan_day as &$d) {
        if ($d['chi_tra_tu_dong']) {
            $d['ten_nguoi_gui'] = 'Hệ thống';
        }
        $time = strtotime($d['thoi_gian']);
        $diff = time() - $time;
        if ($diff < 60)    $d['thoi_gian'] = "Vừa xong";
        elseif ($diff < 3600)  $d['thoi_gian'] = floor($diff / 60) . " phút trước";
        elseif ($diff < 86400) $d['thoi_gian'] = floor($diff / 3600) . " giờ trước";
        else                   $d['thoi_gian'] = floor($diff / 86400) . " ngày trước";
    }
} catch (PDOException $e) {
    // Bỏ qua lỗi truy vấn phụ
}
?>
