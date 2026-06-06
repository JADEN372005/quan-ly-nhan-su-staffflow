<?php
/* API: Xóa nhân viên (AJAX) */
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/ket_noi_db.php';
require_once '../includes/xu_ly_logic.php';

/* Chỉ cho phép admin đăng nhập mới được xóa */
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện chức năng này.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID nhân viên không hợp lệ.']);
    exit;
}

try {
    /* Lấy thông tin ảnh đại diện để xóa file vật lý nếu có */
    $stmtSelect = $pdo->prepare("SELECT anh_dai_dien FROM nhan_vien WHERE id = ?");
    $stmtSelect->execute([$id]);
    $nv = $stmtSelect->fetch();

    if (!$nv) {
        echo json_encode(['success' => false, 'message' => 'Nhân sự không tồn tại.']);
        exit;
    }

    /* Xóa trong CSDL */
    $stmtDelete = $pdo->prepare("DELETE FROM nhan_vien WHERE id = ?");
    $stmtDelete->execute([$id]);

    /* Xóa file ảnh vật lý nếu là file upload cục bộ */
    if (!empty($nv['anh_dai_dien']) && strpos($nv['anh_dai_dien'], 'http') === false) {
        $filePath = '../' . $nv['anh_dai_dien'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    echo json_encode(['success' => true, 'message' => 'Đã xóa nhân sự thành công!']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>
