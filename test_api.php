<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['ma_nhan_vien'] = 'NV_TEST123';
$_POST['title'] = 'Test';
$_POST['category'] = 'PB01';
$_POST['organization'] = 'Test';
$_POST['organization_logo'] = 'test@test.com';
$_POST['goal'] = '1000';

// Mock session
session_start();
$_SESSION['user_id'] = 1;

require 'api/them_nhan_vien.php';
?>
