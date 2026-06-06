<?php
// === API: Lấy thông tin nhân viên theo ID (AJAX) ===
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/ket_noi_db.php';
require_once '../includes/xu_ly_logic.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập.']);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID không hợp lệ.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT nv.*, pb.ten_phong_ban FROM nhan_vien nv LEFT JOIN phong_ban pb ON nv.ma_phong_ban = pb.ma_phong_ban WHERE nv.id = ?");
    $stmt->execute([$id]);
    $nv = $stmt->fetch();

    if (!$nv) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy nhân viên.']);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $nv]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi database: ' . $e->getMessage()]);
}
