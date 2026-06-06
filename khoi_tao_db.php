<?php
// === Cấu hình kết nối Database ===
$host = 'localhost';$username = 'root';$password = '';$dbname = 'quan_ly_nhan_su';
echo "<h2>Tiến trình khởi tạo Database cho StaffFlow (Tiếng Việt)</h2>\n";
try {
    // === Kết nối Server MySQL và tạo Database ===    
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "1. Đã tạo hoặc kết nối thành công Database <b>$dbname</b>.<br>\n";
    $pdo->exec("USE `$dbname`");

    // === Xóa các bảng cũ nếu đã tồn tại ===    
    $pdo->exec("DROP TABLE IF EXISTS lich_su_luong_thuong");
    $pdo->exec("DROP TABLE IF EXISTS nhan_vien");
    $pdo->exec("DROP TABLE IF EXISTS phong_ban");
    $pdo->exec("DROP TABLE IF EXISTS tai_khoan_admin");

    // === Khởi tạo bảng tai_khoan_admin ===    
    $pdo->exec("CREATE TABLE tai_khoan_admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ho_ten VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        mat_khau VARCHAR(255) NOT NULL,
        ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "1.5. Đã tạo bảng <b>tai_khoan_admin</b> (Tài khoản Admin).<br>\n";

    // Nạp tài khoản admin mặc định    
    $hashed_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt_admin = $pdo->prepare("INSERT INTO tai_khoan_admin (ho_ten, email, mat_khau) VALUES (?, ?, ?)");
    $stmt_admin->execute(['Administrator', 'admin@staffflow.com', $hashed_pass]);
    echo "2. Đã chèn tài khoản Admin mặc định (admin@staffflow.com / admin123).<br>\n";

    // === Khởi tạo bảng phong_ban ===
    $pdo->exec("CREATE TABLE phong_ban (
        ma_phong_ban VARCHAR(50) PRIMARY KEY,
        ten_phong_ban VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "2.5. Đã tạo bảng <b>phong_ban</b>.<br>\n";

    // === Khởi tạo bảng nhan_vien ===
    $pdo->exec("CREATE TABLE nhan_vien (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ma_nhan_vien VARCHAR(50) UNIQUE NOT NULL,
        ma_phong_ban VARCHAR(50),
        ho_ten VARCHAR(100) NOT NULL,
        chuc_vu VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        anh_dai_dien VARCHAR(255) DEFAULT 'assets/images/default-avatar.png',
        luong_co_ban BIGINT NOT NULL DEFAULT 0,
        tong_luong_thuong_da_nhan BIGINT NOT NULL DEFAULT 0,
        so_lan_nhan_luong_thuong INT NOT NULL DEFAULT 0,
        ngay_phep_con_lai INT NOT NULL DEFAULT 0,
        nhan_vien_xuat_sac TINYINT(1) NOT NULL DEFAULT 0,
        FOREIGN KEY (ma_phong_ban) REFERENCES phong_ban(ma_phong_ban) ON UPDATE CASCADE ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "3. Đã tạo bảng <b>nhan_vien</b>.<br>\n";

    // === Khởi tạo bảng lich_su_luong_thuong ===
    $pdo->exec("CREATE TABLE lich_su_luong_thuong (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nhan_vien_id INT,
        admin_id INT NULL,
        so_tien BIGINT NOT NULL,
        ten_admin_thuc_hien VARCHAR(255) NOT NULL,
        ghi_chu TEXT,
        chi_tra_tu_dong TINYINT(1) NOT NULL DEFAULT 0,
        ngay_giao_dich TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (nhan_vien_id) REFERENCES nhan_vien(id) ON DELETE CASCADE,
        FOREIGN KEY (admin_id) REFERENCES tai_khoan_admin(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "4. Đã tạo bảng <b>lich_su_luong_thuong</b>.<br>\n";

    // === Nạp dữ liệu mẫu ===
    require_once 'includes/du_lieu_mau.php';

    // Nạp phòng ban
    $stmt_cat = $pdo->prepare("INSERT INTO phong_ban (ma_phong_ban, ten_phong_ban) VALUES (?, ?)");
    foreach ($phong_ban as $ma => $ten) {
        if ($ma === 'all') continue;
        $stmt_cat->execute([$ma, $ten]);
    }
    echo "5. Đã chèn danh mục phòng ban.<br>\n";

    // Nạp nhân viên
    $stmt_camp = $pdo->prepare("INSERT INTO nhan_vien (ma_nhan_vien, ma_phong_ban, ho_ten, chuc_vu, email, anh_dai_dien, luong_co_ban, tong_luong_thuong_da_nhan, so_lan_nhan_luong_thuong, ngay_phep_con_lai, nhan_vien_xuat_sac) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($danh_sach_nhan_vien as $index => $camp) {
        $maNV = "NV" . str_pad($index + 1, 3, "0", STR_PAD_LEFT);
        $stmt_camp->execute([
            $maNV,
            $camp['ma_phong_ban'],
            $camp['ho_ten'],
            $camp['chuc_vu'],
            $camp['email'],
            $camp['anh_dai_dien'],
            $camp['luong_co_ban'],
            $camp['tong_luong_thuong_da_nhan'],
            $camp['so_lan_nhan_luong_thuong'],
            $camp['ngay_phep_con_lai'],
            $camp['nhan_vien_xuat_sac'] ?? 0
        ]);
    }
    echo "6. Đã chèn " . count($danh_sach_nhan_vien) . " nhân viên mẫu.<br>\n";

    // Nạp lịch sử chi trả mẫu
    $pdo->exec("INSERT INTO lich_su_luong_thuong (nhan_vien_id, so_tien, ten_admin_thuc_hien, ghi_chu, chi_tra_tu_dong, ngay_giao_dich) VALUES
        (1, 5000000, 'Administrator', 'Thưởng hoàn thành dự án.', 0, DATE_SUB(NOW(), INTERVAL 15 MINUTE)),
        (2, 2000000, 'Administrator', 'Thưởng tuyển dụng thành công.', 0, DATE_SUB(NOW(), INTERVAL 1 HOUR)),
        (3, 3000000, 'Administrator', 'Thưởng KPI doanh số.', 0, DATE_SUB(NOW(), INTERVAL 3 HOUR)),
        (5, 1000000, 'Administrator', 'Phụ cấp trách nhiệm bổ sung tháng 5.', 0, DATE_SUB(NOW(), INTERVAL 1 DAY))
    ");
    echo "7. Đã chèn các giao dịch lương thưởng lịch sử.<br>\n";

    echo "<br><b>TẤT CẢ ĐÃ HOÀN TẤT THÀNH CÔNG!</b><br>\n";
    echo "<a href='index.php' style='display:inline-block; padding:10px 20px; background:#2ecc71; color:white; text-decoration:none; border-radius:5px; margin-top:20px;'>Quay lại Trang chủ Dashboard</a>";

} catch(PDOException $e) {
    die("<br><b style='color:red;'>LỖI CÀI ĐẶT:</b> " . $e->getMessage());
}
?>
