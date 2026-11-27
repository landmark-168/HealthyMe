<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HealthyMe</title>
<link rel="icon" type="image/png" href="img/hhh.png">
<style>
/* ฟอนต์และพื้นฐาน */
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700&display=swap');
body {
    margin:0;
    font-family: 'Prompt', sans-serif;
    background: #f7f3fc;
    color: #4b0082;
}

/* Navbar */
.navbar {
    background:#fff;
    display:flex;
    flex-wrap:wrap;
    justify-content:space-between;
    align-items:center;
    padding:12px 24px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    border-radius:0 0 12px 12px;
    position: sticky;
    top:0;
    z-index: 1000;
}
.navbar .logo { display:flex; align-items:center; text-decoration:none; }
.navbar .logo img { height:36px; margin-right:12px; }
.navbar .logo span { font-weight:700; font-size:20px; color:#6a1b9a; }
.navbar .menu { display:flex; flex-wrap:wrap; gap:18px; }
.navbar .menu a { text-decoration:none; color:#4b0082; font-weight:600; padding:6px 12px; border-radius:6px; transition:0.3s; }
.navbar .menu a:hover { background:#f3e5f5; color:#9c27b0; }
.navbar .menu img { border-radius:50%; }

/* Hero */
.hero {
    text-align:center;
    margin:20px;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}
.hero img {
    width:100%;
    max-height:400px;
    object-fit:cover;
    transition: transform 0.5s;
}
.hero img:hover { transform:scale(1.05); }

/* Message card */
.message {
    max-width:850px;
    margin:30px auto;
    padding:28px 32px;
    background:#fff;
    border-radius:16px;
    box-shadow:0 12px 24px rgba(150,123,182,0.15);
    line-height:1.7;
    font-size:18px;
    color:#4b0082;
    white-space: pre-line;
    animation:fadeIn 1.5s ease-out;
}

/* CTA button */
.cta {
    text-align:center;
    margin:40px 0;
}
.cta a {
    background:linear-gradient(90deg,#ba68c8,#9c27b0);
    color:#fff;
    padding:16px 32px;
    font-size:20px;
    font-weight:600;
    border-radius:12px;
    text-decoration:none;
    box-shadow:0 6px 12px rgba(150,123,182,0.3);
    transition:0.3s;
}
.cta a:hover { transform: translateY(-3px); box-shadow:0 10px 20px rgba(150,123,182,0.35); }

/* Logout button */
button.logout {
    margin-top:24px;
    padding:12px 24px;
    font-size:16px;
    border:none;
    border-radius:8px;
    background:linear-gradient(90deg,#ab47bc,#8e24aa);
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}
button.logout:hover { transform: translateY(-2px); background:linear-gradient(90deg,#9c27b0,#7b1fa2); }

/* Fade in animation */
@keyframes fadeIn {
    from { opacity:0; transform:translateY(20px); }
    to { opacity:1; transform:translateY(0); }
}

/* Responsive */
@media(max-width:768px){
    .navbar { flex-direction:column; }
    .navbar .menu { flex-direction:column; align-items:flex-start; gap:10px; margin-top:10px; }
    .hero img { max-height:300px; }
}
</style>
</head>
<body>

<div class="navbar">
    <a href="home.php" class="logo">
        <img src="img/hhh.png" alt="HealthyMe Logo">
        <span>HealthyMe</span>
    </a>
    <div class="menu">
        <a href="home.php">หน้าแรก</a>
        <a href="Food.php">อาหาร</a>
        <a href="โปรแกรมออกกำลังกาย.php">โปรแกรมออกกำลังกาย</a>
        <a href="Contact Us.html">Contact Us</a>
        <a href="About Us.html">About Us</a>
        <a href="user.html"><img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" width="28" /></a>
    </div>
</div>

<div class="hero">
    <img src="img/img2.jpg" alt="ภาพภูเขาและฟิตเนส">
</div>

<div class="message">
สวัสดี <?= htmlspecialchars($username) ?>, ยินดีต้อนรับสู่โปรแกรมฟิตเนสออนไลน์ของคุณ!

สัมผัสประสบการณ์การออกกำลังกายที่ออกแบบมาเพื่อคุณโดยเฉพาะ  
ไม่ว่าคุณจะเริ่มต้นหรืออยู่ในเส้นทางฟิตหุ่นมานานแล้ว  
ที่นี่คือพื้นที่ของคุณในการดูแลสุขภาพและเพิ่มพลังชีวิต  

เมนูหลัก  
• คำนวณแคลอรี่ – เข้าใจพลังงานที่บริโภคและเผาผลาญ  
• BMI – ประเมินสุขภาพอย่างแม่นยำ  
• โปรแกรมออกกำลังกาย – วางแผนโดยผู้เชี่ยวชาญ  

ข้อมูลเพิ่มเติม  
• ติดต่อเรา – พร้อมให้คำปรึกษาโดยทีมงานคุณภาพ  
• เกี่ยวกับเรา – รู้จักความตั้งใจของ HealthyMe  

ภาพประกอบ  
บรรยากาศฟิตเนสจริงพร้อมคำแนะนำจากเทรนเนอร์อย่างใกล้ชิด
</div>

<div class="cta">
    <a href="โปรแกรมออกกำลังกาย.php">เริ่มออกกำลังกายเลย!</a>
</div>

<form method="post" action="logout.php" style="text-align:center;">
    <button type="submit" class="logout">ออกจากระบบ</button>
</form>

</body>
</html>
