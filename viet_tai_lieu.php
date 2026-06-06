<?php
// Script tạo file tài liệu UTF-8 - tránh dùng Heredoc để không bị IDE báo lỗi cú pháp.

// ============================================================
// FILE 1: Tổng quan dự án
// ============================================================
$lines = [];
$lines[] = "TỔNG QUAN DỰ ÁN: HỆ THỐNG QUẢN TRỊ & ĐIỀU HÀNH NHÂN SỰ CAO CẤP (STAFFFLOW)";
$lines[] = "(Phiên bản Việt hóa toàn diện - Có CRUD AJAX, biểu đồ Chart.js, xác thực tài khoản Admin)";
$lines[] = "";
$lines[] = "1. MỤC TIÊU DỰ ÁN";
$lines[] = "Dự án StaffFlow là hệ thống Quản trị & Điều hành nhân sự cao cấp dành cho Admin doanh nghiệp.";
$lines[] = "Mục đích: quản lý thông tin nhân viên, cơ cấu tổ chức theo phòng ban, theo dõi quỹ lương cơ bản,";
$lines[] = "ngày phép và ghi nhận lịch sử chi trả lương thưởng, phụ cấp, KPI định kỳ.";
$lines[] = "Giao diện: Thiết kế hiện đại theo phong cách Glassmorphism, cao cấp và chuyên nghiệp.";
$lines[] = "Toàn bộ cấu trúc tệp tin và CSDL đã được Việt hóa 100%.";
$lines[] = "";
$lines[] = "2. CÔNG NGHỆ SỬ DỤNG";
$lines[] = "- Frontend: HTML5, CSS3, JavaScript + Bootstrap 5 (responsive), Glassmorphism UI.";
$lines[] = "- Biểu đồ: Chart.js (biểu đồ cột và hình tròn theo phòng ban / quỹ lương).";
$lines[] = "- Backend: PHP thuần (không framework).";


































































































$duAnContent = file_exists('Giai_Thich_Du_An.txt') ? file_get_contents('Giai_Thich_Du_An.txt') : implode("\n", $lines);
$codeContent = file_exists('Giai_Thich_Code_Chi_Tiet.txt') ? file_get_contents('Giai_Thich_Code_Chi_Tiet.txt') : '';

file_put_contents('Giai_Thich_Du_An.txt', "\xEF\xBB\xBF" . trim(str_replace("\xEF\xBB\xBF", '', $duAnContent)));
file_put_contents('Giai_Thich_Code_Chi_Tiet.txt', "\xEF\xBB\xBF" . trim(str_replace("\xEF\xBB\xBF", '', $codeContent)));

echo "Docs written successfully with UTF-8 BOM.";
?>
