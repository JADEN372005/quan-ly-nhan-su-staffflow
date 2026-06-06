<?php
/* Dữ liệu mẫu cho hệ thống quản lý nhân sự StaffFlow */

$phong_ban = [
    'all' => 'Tất cả phòng ban',
    'it' => 'Phòng Công nghệ (IT)',
    'hr' => 'Phòng Nhân sự (HR)',
    'sales' => 'Phòng Kinh doanh (Sales)',
    'marketing' => 'Phòng Marketing',
    'finance' => 'Phòng Tài chính'
];

$danh_sach_nhan_vien = [
    [
        'id' => 1,
        'ma_nhan_vien' => 'NV001',
        'ma_phong_ban' => 'it',
        'ho_ten' => 'Nguyễn Minh Tuấn',
        'chuc_vu' => 'Trưởng phòng IT',
        'email' => 'tuan.nguyen@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 35000000,
        'tong_luong_thuong_da_nhan' => 35000000,
        'so_lan_nhan_luong_thuong' => 14,
        'ngay_phep_con_lai' => 12,
        'nhan_vien_xuat_sac' => 1
    ],
    [
        'id' => 2,
        'ma_nhan_vien' => 'NV002',
        'ma_phong_ban' => 'hr',
        'ho_ten' => 'Trần Thu Thảo',
        'chuc_vu' => 'Chuyên viên Tuyển dụng',
        'email' => 'thao.tran@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 18000000,
        'tong_luong_thuong_da_nhan' => 18000000,
        'so_lan_nhan_luong_thuong' => 8,
        'ngay_phep_con_lai' => 10,
        'nhan_vien_xuat_sac' => 0
    ],
    [
        'id' => 3,
        'ma_nhan_vien' => 'NV003',
        'ma_phong_ban' => 'sales',
        'ho_ten' => 'Lê Huy Hoàng',
        'chuc_vu' => 'Trưởng nhóm Sales',
        'email' => 'hoang.le@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 25000000,
        'tong_luong_thuong_da_nhan' => 45000000,
        'so_lan_nhan_luong_thuong' => 20,
        'ngay_phep_con_lai' => 5,
        'nhan_vien_xuat_sac' => 1
    ],
    [
        'id' => 4,
        'ma_nhan_vien' => 'NV004',
        'ma_phong_ban' => 'marketing',
        'ho_ten' => 'Phạm Thị Mai',
        'chuc_vu' => 'Chuyên viên Marketing',
        'email' => 'mai.pham@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 16000000,
        'tong_luong_thuong_da_nhan' => 12000000,
        'so_lan_nhan_luong_thuong' => 5,
        'ngay_phep_con_lai' => 14,
        'nhan_vien_xuat_sac' => 0
    ],
    [
        'id' => 5,
        'ma_nhan_vien' => 'NV005',
        'ma_phong_ban' => 'it',
        'ho_ten' => 'Vũ Đức Hải',
        'chuc_vu' => 'Lập trình viên Backend',
        'email' => 'hai.vu@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 22000000,
        'tong_luong_thuong_da_nhan' => 15000000,
        'so_lan_nhan_luong_thuong' => 6,
        'ngay_phep_con_lai' => 10,
        'nhan_vien_xuat_sac' => 0
    ],
    [
        'id' => 6,
        'ma_nhan_vien' => 'NV006',
        'ma_phong_ban' => 'finance',
        'ho_ten' => 'Đỗ Hoàng Anh',
        'chuc_vu' => 'Kế toán trưởng',
        'email' => 'anh.do@company.com',
        'anh_dai_dien' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=600&auto=format&fit=crop',
        'luong_co_ban' => 28000000,
        'tong_luong_thuong_da_nhan' => 28000000,
        'so_lan_nhan_luong_thuong' => 20,
        'ngay_phep_con_lai' => 8,
        'nhan_vien_xuat_sac' => 1
    ]
];

/* Hàm format tiền tệ (VNĐ) */
if (!function_exists('formatVND')) {
    function formatVND($amount) {
        return number_format($amount, 0, ',', '.') . 'đ';
    }
}

/* Hàm tính phần trăm tiến độ KPI */
if (!function_exists('getProgress')) {
    function getProgress($raised, $goal) {
        if ($goal <= 0) return 0;
        return min(100, round(($raised / $goal) * 100));
    }
}
?>