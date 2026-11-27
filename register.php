<?php
session_start();

// เชื่อมฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "healthyme_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$success = false; // ตรวจสอบการสมัครสำเร็จ
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "รหัสผ่านไม่ตรงกัน!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
        $stmt->bind_param("ss", $username, $hash);

        try {
            if ($stmt->execute()) {
                $success = true;
            } else {
                $message = "เกิดข้อผิดพลาด: " . $stmt->error;
            }
        } catch (Exception $e) {
            $message = "ชื่อผู้ใช้นี้มีอยู่แล้ว!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก | HealthyMe</title>
<style>
:root {
    --primary-color: #8B5CF6;
    --secondary-color: #fff;
    --danger-color: #e91e63;
    --card-shadow: rgba(139,92,246,0.2);
}
body {
    font-family: 'Prompt', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background: url('img/run.png') no-repeat center center fixed;
    background-size: cover;
}
.box {
    background: rgba(255,255,255,0.95);
    padding: 28px 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px var(--card-shadow);
    width: 360px;
    text-align: center;
}
h2 { margin-bottom: 18px; color: var(--primary-color); }
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 12px;
    transition: 0.3s;
}
input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 10px var(--card-shadow);
    outline: none;
}
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background-color: var(--primary-color);
    color: var(--secondary-color);
    border: none;
    border-radius: 12px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
}
button:hover {
    background-color: #a97bfa;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px var(--card-shadow);
}
.msg-box {
    background: #f8f0ff;
    padding: 20px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 8px 20px var(--card-shadow);
    margin-top: 15px;
}
.msg-box p {
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 12px;
}
.btn-success {
    display: inline-block;
    padding: 10px 20px;
    background: var(--primary-color);
    color: var(--secondary-color);
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
}
.btn-success:hover {
    background: #a97bfa;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px var(--card-shadow);
}
.msg-error {
    color: var(--danger-color);
    font-weight: bold;
    margin-top: 12px;
}
</style>
</head>
<body>
<div class="box">
  <h2>สมัครสมาชิก</h2>

  <?php if($success): ?>
    <div class="msg-box">
        <p>สมัครสมาชิกสำเร็จ!</p>
        <a href="login.php" class="btn-success">ไปที่หน้าเข้าสู่ระบบ</a>
    </div>
  <?php else: ?>
    <form method="post">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <input type="password" name="confirm" placeholder="ยืนยันรหัสผ่าน" required>
        <button type="submit">สมัคร</button>
    </form>
    <?php if($message) echo "<div class='msg-error'>$message</div>"; ?>
    <p style="margin-top:10px;">มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
  <?php endif; ?>
</div>
</body>
</html>
