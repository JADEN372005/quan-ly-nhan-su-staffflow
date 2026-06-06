# Hướng Dẫn Cài Đặt và Chạy Dự Án StaffFlow Trên Máy Tính Mới

Dự án StaffFlow được thiết kế để dễ dàng triển khai trên bất kỳ máy tính Windows nào thông qua XAMPP, với hệ thống tự động khởi tạo cơ sở dữ liệu (Database). Bạn không cần phải thao tác thủ công với phpMyAdmin.

## Bước 1: Cài đặt Môi trường (XAMPP)
1. Tải phần mềm **XAMPP** từ trang chủ (https://www.apachefriends.org).
2. Cài đặt XAMPP bình thường (chỉ cần chọn cài Apache và MySQL là đủ).
3. Mở **XAMPP Control Panel**.
4. Bấm nút **Start** ở 2 mục: **Apache** và **MySQL**. (Đảm bảo cả hai đều chuyển sang màu xanh lá).

## Bước 2: Copy Mã Nguồn Dự Án
1. Copy toàn bộ thư mục dự án này (`websitecuatona`).
2. Dán thư mục dự án vào đường dẫn: `C:\xampp\htdocs\`.
3. Lúc này, đường dẫn của bạn sẽ là: `C:\xampp\htdocs\websitecuatona`.

## Bước 3: Khởi Tạo Cơ Sở Dữ Liệu Tự Động
1. Mở trình duyệt web (Chrome, Edge, Cốc Cốc, v.v.).
2. Truy cập vào đường dẫn sau để hệ thống tự động tạo Database, các bảng và nạp dữ liệu mẫu:
   👉 `http://localhost/websitecuatona/khoi_tao_db.php`
3. Đợi khoảng 1-2 giây, bạn sẽ thấy thông báo **"TẤT CẢ ĐÃ HOÀN TẤT THÀNH CÔNG!"** hiện lên.
4. Bấm vào nút "Quay lại Trang chủ Dashboard" trên màn hình đó.

## Bước 4: Đăng Nhập Hệ Thống
Hệ thống đã tự động tạo một tài khoản Quản trị viên mặc định để bạn sử dụng:
- **Email đăng nhập:** `admin@staffflow.com`
- **Mật khẩu:** `admin123`

Đăng nhập bằng tài khoản này, bạn sẽ có toàn quyền Thêm, Sửa, Xóa nhân sự và thực hiện tính năng Chi trả lương/thưởng.

---
**Lưu ý kỹ thuật:** Hệ thống yêu cầu PHP phiên bản 7.4 hoặc 8.x trở lên và MySQL/MariaDB hoạt động ổn định trên cổng 3306.
