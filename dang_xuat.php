<?php
/* === Xử lý đăng xuất tài khoản === */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_unset();
session_destroy();

header('Location: dang_nhap.php');
exit;
?>
