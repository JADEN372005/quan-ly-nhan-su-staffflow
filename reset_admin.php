<?php
require_once 'includes/ket_noi_db.php';

$email = 'admin@staffflow.com';
$mat_khau = 'admin123';
$hashed = password_hash($mat_khau, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE tai_khoan_admin SET mat_khau = ? WHERE email = ?");
$stmt->execute([$hashed, $email]);
echo "Password reset to admin123 for admin@staffflow.com\n";
?>
