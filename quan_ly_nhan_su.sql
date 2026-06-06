-- ====================================================================
-- CƠ SỞ DỮ LIỆU: quan_ly_nhan_su (Hệ thống quản lý nhân sự StaffFlow)
-- ====================================================================

CREATE DATABASE IF NOT EXISTS `quan_ly_nhan_su` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `quan_ly_nhan_su`;

-- --------------------------------------------------------------------
-- 1. BẢNG: tai_khoan_admin
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `tai_khoan_admin`;
CREATE TABLE `tai_khoan_admin` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ho_ten` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `mat_khau` VARCHAR(255) NOT NULL,
    `ngay_tao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 2. BẢNG: phong_ban
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `phong_ban`;
CREATE TABLE `phong_ban` (
    `ma_phong_ban` VARCHAR(50) PRIMARY KEY,
    `ten_phong_ban` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 3. BẢNG: nhan_vien
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `nhan_vien`;
CREATE TABLE `nhan_vien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_nhan_vien` VARCHAR(50) UNIQUE NOT NULL,
    `ma_phong_ban` VARCHAR(50),
    `ho_ten` VARCHAR(255) NOT NULL,
    `chuc_vu` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NULL,
    `anh_dai_dien` VARCHAR(255) NULL,
    `luong_co_ban` BIGINT NOT NULL DEFAULT 0,
    `tong_luong_thuong_da_nhan` BIGINT NOT NULL DEFAULT 0,
    `so_lan_nhan_luong_thuong` INT NOT NULL DEFAULT 0,
    `ngay_phep_con_lai` INT NOT NULL DEFAULT 0,
    `nhan_vien_xuat_sac` TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (`ma_phong_ban`) REFERENCES `phong_ban` (`ma_phong_ban`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- 4. BẢNG: lich_su_luong_thuong
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `lich_su_luong_thuong`;
CREATE TABLE `lich_su_luong_thuong` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nhan_vien_id` INT,
    `admin_id` INT NULL,
    `so_tien` BIGINT NOT NULL,
    `ten_admin_thuc_hien` VARCHAR(255) NOT NULL,
    `ghi_chu` TEXT,
    `chi_tra_tu_dong` TINYINT(1) NOT NULL DEFAULT 0,
    `ngay_giao_dich` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`admin_id`) REFERENCES `tai_khoan_admin` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================================
-- DỮ LIỆU MẪU BAN ĐẦU (SEED DATA)
-- ====================================================================

-- Nạp dữ liệu phòng ban
INSERT INTO `phong_ban` (`ma_phong_ban`, `ten_phong_ban`) VALUES
('it', 'Phòng Công nghệ Thông tin'),
('hr', 'Phòng Nhân sự'),
('sales', 'Phòng Kinh doanh'),
('marketing', 'Phòng Marketing'),
('finance', 'Phòng Tài chính');

-- Nạp tài khoản Admin mặc định (Email: admin@company.com | Mật khẩu: admin123)
-- Chuỗi hash Bcrypt dưới đây tương ứng với mật khẩu 'admin123'
INSERT INTO `tai_khoan_admin` (`ho_ten`, `email`, `mat_khau`) VALUES
('Administrator', 'admin@company.com', '$2y$10$e0MYzXy5DF1.K8nB.eJ1.eH8.35yD/3.G2.98Q7Z.vG/Fk3O9H2gK');

-- Nạp danh sách nhân sự mẫu
INSERT INTO `nhan_vien` (`id`, `ma_nhan_vien`, `ma_phong_ban`, `ho_ten`, `chuc_vu`, `email`, `anh_dai_dien`, `luong_co_ban`, `tong_luong_thuong_da_nhan`, `so_lan_nhan_luong_thuong`, `ngay_phep_con_lai`, `nhan_vien_xuat_sac`) VALUES
(1, 'NV001', 'it', 'Nguyễn Minh Tuấn', 'Lập trình viên Senior', 'tuan.nguyen@company.com', 'https://ui-avatars.com/api/?name=Nguy%E1%BB%85n+Minh+Tu%E1%BB%91n&background=0984e3&color=fff&size=128', 25000000, 5000000, 1, 12, 1),
(2, 'NV002', 'hr', 'Trần Thị Mai', 'Trưởng phòng Nhân sự', 'mai.tran@company.com', 'https://ui-avatars.com/api/?name=Tr%E1%BA%A7n+Th%E1%BB%8B+Mai&background=0984e3&color=fff&size=128', 18000000, 2000000, 1, 10, 0),
(3, 'NV003', 'sales', 'Lê Hoàng Nam', 'Chuyên viên Tư vấn', 'nam.le@company.com', 'https://ui-avatars.com/api/?name=L%C3%AA+Ho%C3%A0ng+Nam&background=0984e3&color=fff&size=128', 12000000, 3000000, 1, 14, 0),
(4, 'NV004', 'marketing', 'Phạm Hồng Nhung', 'Nhân viên Marketing', 'nhung.pham@company.com', 'https://ui-avatars.com/api/?name=Ph%E1%BA%A1m+H%E1%BB%93ng+Nhung&background=0984e3&color=fff&size=128', 11000000, 0, 0, 8, 1),
(5, 'NV005', 'finance', 'Đỗ Anh Đức', 'Kiểm toán viên', 'duc.do@company.com', 'https://ui-avatars.com/api/?name=%C4%90%E1%BB%97+Anh+%C4%90%E1%BB%A9c&background=0984e3&color=fff&size=128', 16000000, 1000000, 1, 15, 0),
(6, 'NV006', 'it', 'Hoàng Văn Khánh', 'Kỹ sư Hệ thống', 'khanh.hoang@company.com', 'https://ui-avatars.com/api/?name=Ho%C3%A0ng+V%C4%83n+Kh%C3%A1nh&background=0984e3&color=fff&size=128', 22000000, 0, 0, 11, 0);

-- Nạp lịch sử chi trả lương thưởng mẫu
INSERT INTO `lich_su_luong_thuong` (`nhan_vien_id`, `so_tien`, `ten_admin_thuc_hien`, `ghi_chu`, `chi_tra_tu_dong`, `ngay_giao_dich`) VALUES
(1, 5000000, 'Thành tích xuất sắc', 'Thưởng hiệu quả công việc tháng này cho anh Tuấn.', 0, DATE_SUB(NOW(), INTERVAL 15 MINUTE)),
(2, 2000000, 'Tuyển dụng tốt', 'Thưởng tuyển dụng thành công 2 nhân sự Senior.', 0, DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(3, 3000000, 'Doanh số vượt chỉ tiêu', 'Đạt vượt chỉ tiêu doanh số tuần.', 0, DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(5, 1000000, 'Phụ cấp trách nhiệm', 'Phụ cấp bổ sung tháng này.', 0, DATE_SUB(NOW(), INTERVAL 1 DAY));
