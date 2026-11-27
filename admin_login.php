<?php
// 🔹 เปิดการแสดงผล error ชั่วคราว
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // เชื่อมฐานข้อมูล
    $conn = new mysqli("localhost", "root", "", "healthyme_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // ดึงข้อมูล user จาก DB
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $user_db, $hashed_pass, $role);
        $stmt->fetch();

        // ตรวจสอบ password hash และ role admin
        if (password_verify($password, $hashed_pass) && $role === "admin") {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user_db;

            // บันทึก login log
            $ip = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];

            $stmt2 = $conn->prepare(
                "INSERT INTO login_logs (user_id, username, role, ip_address, user_agent, login_time) 
                VALUES (?, ?, ?, ?, ?, NOW())"
            );

            if (!$stmt2) {
                die("Prepare for log failed: " . $conn->error);
            }

            $stmt2->bind_param("issss", $user_id, $user_db, $role, $ip, $user_agent);

            if (!$stmt2->execute()) {
                die("Execute log failed: " . $stmt2->error);
            }

            $stmt2->close();
            $stmt->close();
            $conn->close();

            header("Location: admin_menu.php");
            exit();
        } else {
            $message = "❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
        }
    } else {
        $message = "❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบแอดมิน</title>
<style>
:root {
    --primary-color: #8B5CF6; /* ม่วง */
    --secondary-color: #ffffff; /* ขาว */
    --card-shadow: rgba(139, 92, 246, 0.2);
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f8f0ff, #ffffff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-box {
    background: var(--secondary-color);
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 10px 25px var(--card-shadow);
    width: 320px;
    transition: 0.3s;
}

.login-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px var(--card-shadow);
}

h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 25px;
}

input {
    display: block;
    margin: 12px 0;
    padding: 10px;
    width: 100%;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 8px var(--card-shadow);
    outline: none;
}

button {
    padding: 12px;
    width: 100%;
    background-color: var(--primary-color);
    color: var(--secondary-color);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
}

button:hover {
    background-color: #a97bfa;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px var(--card-shadow);
}

.message {
    color: red;
    text-align: center;
    margin-top: 10px;
    font-weight: bold;
}
</style>
</head>
<body>
<div class="login-box">
    <h2>เข้าสู่ระบบแอดมิน</h2>
    <form method="post">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit" name="login">เข้าสู่ระบบ</button>
    </form>
    <?php if(isset($message) && $message !== ""): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
</div>
</body>
</html>
