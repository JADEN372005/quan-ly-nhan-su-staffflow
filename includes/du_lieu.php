<?php
require_once __DIR__ . '/ket_noi_db.php';

// Hàm format tiền tệ
if (!function_exists('formatVND')) {
    function formatVND($amount) {
        return number_format($amount, 0, ',', '.') . 'đ';
    }
}

// Hàm tính phần trăm tiến trình KPI
if (!function_exists('getProgress')) {
    function getProgress($raised, $goal) {
        if ($goal <= 0) return 0;
        return min(100, round(($raised / $goal) * 100));
    }
}

$phong_ban = ['all' => 'Tất cả phòng ban'];
$danh_sach_nhan_vien = [];

if (isset($pdo)) {
    try {
        // Lấy danh sách phòng ban
        $stmt_pb = $pdo->query("SELECT ma_phong_ban, ten_phong_ban FROM phong_ban");
        while ($row = $stmt_pb->fetch()) {
            $phong_ban[$row['ma_phong_ban']] = $row['ten_phong_ban'];
        }

        // Lấy danh sách nhân viên
        $stmt_nv = $pdo->query("SELECT * FROM nhan_vien ORDER BY id DESC");
        while ($row = $stmt_nv->fetch()) {
            $danh_sach_nhan_vien[] = [
                'id' => $row['id'],
                'ma_nhan_vien' => $row['ma_nhan_vien'],
                'ma_phong_ban' => $row['ma_phong_ban'],
                'ho_ten' => $row['ho_ten'],
                'chuc_vu' => $row['chuc_vu'],
                'email' => $row['email'],
                'anh_dai_dien' => $row['anh_dai_dien'],
                'luong_co_ban' => intval($row['luong_co_ban']),
                'tong_luong_thuong_da_nhan' => intval($row['tong_luong_thuong_da_nhan']),
                'so_lan_nhan_luong_thuong' => intval($row['so_lan_nhan_luong_thuong']),
                'ngay_phep_con_lai' => intval($row['ngay_phep_con_lai']),
                'nhan_vien_xuat_sac' => (bool)$row['nhan_vien_xuat_sac']
            ];
        }
    } catch (PDOException $e) {
        // Nếu lỗi DB thì dùng mảng rỗng để không crash
    }
}
?>
