<?php
/* API: Sửa thông tin nhân viên (AJAX) */
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/ket_noi_db.php';
require_once '../includes/xu_ly_logic.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$nhanVienId = intval($_POST['nhan_vien_id'] ?? 0);
$maNhanVien = htmlspecialchars(trim($_POST['ma_nhan_vien'] ?? ''));
$hoTen      = htmlspecialchars(trim($_POST['title'] ?? ''));
$phongBan   = htmlspecialchars(trim($_POST['category'] ?? ''));
$chucVu     = htmlspecialchars(trim($_POST['organization'] ?? ''));
$email      = htmlspecialchars(trim($_POST['organization_logo'] ?? ''));
$luong      = intval(str_replace(['.', ','], '', $_POST['goal'] ?? 0));
$ngayPhep   = intval($_POST['days_left'] ?? 0);
$xucSac     = isset($_POST['is_urgent']) ? 1 : 0;

if ($nhanVienId <= 0 || empty($maNhanVien) || empty($hoTen) || empty($phongBan) || empty($chucVu) || empty($email) || $luong <= 0) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ hoặc thiếu trường bắt buộc.']);
    exit;
}

/* Kiểm tra mã nhân viên trùng lặp (trừ ID hiện tại) */
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM nhan_vien WHERE ma_nhan_vien = ? AND id != ?");
    $stmt->execute([$maNhanVien, $nhanVienId]);
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        echo json_encode(['success' => false, 'message' => 'Mã nhân viên đã tồn tại trên hệ thống!']);
        exit;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kiểm tra mã: ' . $e->getMessage()]);
    exit;
}

/* Lấy ảnh cũ */
$stmtImg = $pdo->prepare("SELECT anh_dai_dien FROM nhan_vien WHERE id = ?");
$stmtImg->execute([$nhanVienId]);
$imagePath = $stmtImg->fetchColumn() ?: 'assets/images/default-avatar.png';

/* Xử lý upload ảnh mới nếu có */
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadFileDir = '../assets/images/uploads/';
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }
    
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileNameCmps = explode(".", $fileName);
    $imageExtension = strtolower(end($fileNameCmps));
    $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg', 'webp');
    
    if (in_array($imageExtension, $allowedfileExtensions)) {
        $newImageName = 'nv_' . uniqid() . '.' . $imageExtension;
        $dest = $uploadFileDir . $newImageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            /* Xóa ảnh cũ nếu là file cục bộ */
            if (!empty($imagePath) && file_exists('../' . $imagePath) && strpos($imagePath, 'http') === false) {
                @unlink('../' . $imagePath);
            }
            $imagePath = 'assets/images/uploads/' . $newImageName;
        }
    }
}

/* Cập nhật database */
try {
    $stmt = $pdo->prepare("UPDATE nhan_vien SET ma_nhan_vien = ?, ma_phong_ban = ?, ho_ten = ?, chuc_vu = ?, email = ?, anh_dai_dien = ?, luong_co_ban = ?, ngay_phep_con_lai = ?, nhan_vien_xuat_sac = ? WHERE id = ?");
    $stmt->execute([$maNhanVien, $phongBan, $hoTen, $chucVu, $email, $imagePath, $luong, $ngayPhep, $xucSac, $nhanVienId]);

    /* Lấy tên phòng ban */
    $stmtPB = $pdo->prepare("SELECT ten_phong_ban FROM phong_ban WHERE ma_phong_ban = ?");
    $stmtPB->execute([$phongBan]);
    $tenPB = $stmtPB->fetchColumn() ?: $phongBan;

    /* Lấy dữ liệu đầy đủ sau cập nhật để trả về */
    $stmtFull = $pdo->prepare("SELECT * FROM nhan_vien WHERE id = ?");
    $stmtFull->execute([$nhanVienId]);
    $nv = $stmtFull->fetch();

    $kpi = ($nv['luong_co_ban'] > 0) ? min(100, round(($nv['tong_luong_thuong_da_nhan'] / $nv['luong_co_ban']) * 100)) : 0;

    echo json_encode([
        'success' => true,
        'message' => "Đã cập nhật thành công thông tin <strong>$hoTen</strong>!",
        'data' => array_merge($nv, ['ten_phong_ban' => $tenPB, 'kpi' => $kpi])
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>