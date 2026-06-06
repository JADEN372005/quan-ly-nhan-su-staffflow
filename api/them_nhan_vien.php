<?php
/* API: Thêm nhân viên mới (AJAX) */
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/ket_noi_db.php';
require_once '../includes/xu_ly_logic.php';

/* Chỉ cho phép đăng nhập admin */
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$maNhanVien   = htmlspecialchars(trim($_POST['ma_nhan_vien'] ?? ''));
$hoTen        = htmlspecialchars(trim($_POST['title'] ?? ''));
$phongBan     = htmlspecialchars(trim($_POST['category'] ?? ''));
$chucVu       = htmlspecialchars(trim($_POST['organization'] ?? ''));
$email        = htmlspecialchars(trim($_POST['organization_logo'] ?? ''));
$luong        = intval(str_replace(['.', ','], '', $_POST['goal'] ?? 0));
$ngayPhep     = intval($_POST['days_left'] ?? 0);
$xucSac       = isset($_POST['is_urgent']) ? 1 : 0;

if (empty($maNhanVien) || empty($hoTen) || empty($phongBan) || empty($chucVu) || empty($email) || $luong <= 0) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ các trường bắt buộc.']);
    exit;
}

/* Kiểm tra mã nhân viên trùng lặp */
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM nhan_vien WHERE ma_nhan_vien = ?");
    $stmt->execute([$maNhanVien]);
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        echo json_encode(['success' => false, 'message' => 'Mã nhân viên đã tồn tại!']);
        exit;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kiểm tra mã: ' . $e->getMessage()]);
    exit;
}

/* Xử lý upload ảnh đại diện */
$imagePath = 'assets/images/default-avatar.png';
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
            $imagePath = 'assets/images/uploads/' . $newImageName;
        }
    }
}

/* Thêm vào database */
try {
    $stmt = $pdo->prepare("INSERT INTO nhan_vien (ma_nhan_vien, ma_phong_ban, ho_ten, chuc_vu, email, anh_dai_dien, luong_co_ban, tong_luong_thuong_da_nhan, so_lan_nhan_luong_thuong, ngay_phep_con_lai, nhan_vien_xuat_sac) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, ?, ?)");
    $stmt->execute([$maNhanVien, $phongBan, $hoTen, $chucVu, $email, $imagePath, $luong, $ngayPhep, $xucSac]);
    $newId = $pdo->lastInsertId();

    /* Lấy tên phòng ban */
    $stmtPB = $pdo->prepare("SELECT ten_phong_ban FROM phong_ban WHERE ma_phong_ban = ?");
    $stmtPB->execute([$phongBan]);
    $tenPB = $stmtPB->fetchColumn() ?: $phongBan;

    echo json_encode([
        'success' => true,
        'message' => "Đã thêm thành công nhân sự <strong>$hoTen</strong>!",
        'data' => [
            'id'                      => $newId,
            'ma_nhan_vien'            => $maNhanVien,
            'ma_phong_ban'            => $phongBan,
            'ten_phong_ban'           => $tenPB,
            'ho_ten'                  => $hoTen,
            'chuc_vu'                 => $chucVu,
            'email'                   => $email,
            'anh_dai_dien'            => $imagePath,
            'luong_co_ban'            => $luong,
            'tong_luong_thuong_da_nhan' => 0,
            'so_lan_nhan_luong_thuong'  => 0,
            'ngay_phep_con_lai'       => $ngayPhep,
            'nhan_vien_xuat_sac'      => $xucSac,
            'kpi'                     => 0,
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>
