<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เมนูแอดมิน | HealthyMe</title>
<style>
:root {
    --primary-color: #8B5CF6; /* ม่วง */
    --secondary-color: #ffffff; /* ขาว */
    --card-bg: #ffffff;
    --card-shadow: rgba(139, 92, 246, 0.2);
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f8ff;
    color: #333;
    margin: 40px;
}

h1 {
    color: var(--primary-color);
    margin-bottom: 30px;
}

a {
    display: block;
    margin: 15px 0;
    padding: 15px 0;
    background-color: var(--primary-color);
    color: var(--secondary-color);
    text-decoration: none;
    width: 250px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
}

a:hover {
    background-color: #a97bfa;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px var(--card-shadow);
}

.logout {
    background-color: #c0392b;
    box-shadow: 0 6px 15px rgba(192, 57, 43, 0.3);
}

.logout:hover {
    background-color: #e74c3c;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(192, 57, 43, 0.3);
}
</style>
</head>
<body>
<h1>เมนูแอดมิน</h1>

<a href="admin_food_single.php">จัดการข้อมูลอาหาร</a>
<a href="admin_program.php">จัดการโปรแกรมออกกำลังกาย</a>
<a href="login_logs.php">ดูประวัติการเข้าสู่ระบบ</a>
<a href="logout.php" class="logout">ออกจากระบบ</a>

</body>
</html>
