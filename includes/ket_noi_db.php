<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối PDO
$host   = 'localhost';
$dbname = 'quan_ly_nhan_su';
$user   = 'root';
$pass   = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Hiển thị hướng dẫn nếu chưa khởi tạo DB
    die('
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Lỗi kết nối CSDL - StaffFlow</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card border-0 shadow-lg rounded-4 p-5 text-center" style="max-width:500px;">
            <h2 class="text-danger mb-3"><i class="fas fa-database"></i> Chưa khởi tạo CSDL</h2>
            <p class="text-muted mb-4">Không thể kết nối tới cơ sở dữ liệu <strong>quan_ly_nhan_su</strong>.</p>
            <a href="khoi_tao_db.php" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                Chạy khởi tạo CSDL ngay
            </a>
            <p class="text-danger small mt-3">' . htmlspecialchars($e->getMessage()) . '</p>
        </div>
    </body>
    </html>');
}
?>