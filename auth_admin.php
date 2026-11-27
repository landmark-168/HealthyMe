<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php"); // ถ้าไม่ใช่ admin ส่งไปล็อคอิน
    exit;
}
?>
