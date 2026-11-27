<?php
session_start();
$conn = new mysqli("localhost", "root", "", "healthyme_db");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // บันทึก log
            $ip = $_SERVER['REMOTE_ADDR'];
            $agent = $_SERVER['HTTP_USER_AGENT'];
            $log = $conn->prepare("INSERT INTO login_logs (user_id, username, role, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
            $log->bind_param("issss", $row['id'], $row['username'], $row['role'], $ip, $agent);
            $log->execute();

            if ($row['role'] === 'admin') {
                header("Location: view_logs.php");
            } else {
                header("Location: home.php");
            }
            exit;
        } else {
            $message = "รหัสผ่านไม่ถูกต้อง!";
        }
    } else {
        $message = "ไม่พบบัญชีผู้ใช้นี้!";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ - HealthyMe</title>
<link rel="icon" href="img/img1.png">
<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700&display=swap');

:root {
    --primary-color: #8B5CF6; /* สีม่วง */
    --secondary-color: #fff;
    --card-shadow: rgba(139,92,246,0.2);
    --danger-color: #e91e63;
}

body {
    font-family:'Prompt',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
    background: url('img/run.png') no-repeat center center fixed;
    background-size: cover;
}

.box {
    background: rgba(255,255,255,0.95);
    padding:32px 36px;
    border-radius:16px;
    box-shadow:0 10px 30px var(--card-shadow);
    width:360px;
    text-align:center;
}

h2 {
    margin-bottom:20px;
    color: var(--primary-color);
}

input {
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:12px;
    font-size:16px;
}

input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 10px var(--card-shadow);
    outline: none;
}

button {
    width:100%;
    padding:12px;
    background: var(--primary-color);
    color: var(--secondary-color);
    border:none;
    border-radius:12px;
    font-size:16px;
    cursor:pointer;
    font-weight:bold;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
}

button:hover {
    background: #a97bfa;
    transform:translateY(-2px);
    box-shadow: 0 10px 25px var(--card-shadow);
}

.msg {
    text-align:center;
    margin-top:12px;
    color: var(--danger-color);
    font-weight:bold;
}

p {
    text-align:center;
    margin-top:12px;
}

a {
    color: var(--primary-color);
    text-decoration:none;
    font-weight:bold;
}

a:hover {
    color:#a97bfa;
}
</style>
</head>
<body>
<div class="box">
<h2>เข้าสู่ระบบ</h2>
<form method="post">
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button type="submit">เข้าสู่ระบบ</button>
</form>
<?php if($message) echo "<div class='msg'>".htmlspecialchars($message)."</div>"; ?>
<p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
</div>
</body>
</html>
