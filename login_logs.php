<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","healthyme_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$sql = "SELECT * FROM login_logs ORDER BY login_time DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ประวัติการเข้าสู่ระบบ | Admin</title>
<style>

:root {
    --primary-color: #8B5CF6; /* ม่วง */
    --secondary-color: #ffffff; /* ขาว */
    --card-shadow: rgba(139, 92, 246, 0.2);
    --button-color: #8B5CF6;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f0ff;
    margin: 20px;
}

h2 {
    color: var(--primary-color);
}

a {
    display: inline-block;
    margin: 10px 0;
    padding: 8px 12px;
    background: var(--button-color);
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    box-shadow: 0 5px 15px var(--card-shadow);
    transition: 0.3s;
}

a:hover {
    background: #a97bfa;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px var(--card-shadow);
}

table {
    border-collapse: collapse;
    width: 100%;
    background: var(--secondary-color);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 20px var(--card-shadow);
}

th, td {
    padding: 12px 10px;
    text-align: center;
}

th {
    background: #f0e6ff;
    color: #333;
}

tr:nth-child(even) {
    background: #faf5ff;
}


</style>
</head>
<body>
<h2>ประวัติการเข้าสู่ระบบ</h2>
<a href="admin_menu.php">⬅ กลับเมนูแอดมิน</a>

<table>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>IP Address</th>
    <th>User Agent</th>
    <th>Login Time</th>
</tr>
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['user_id']."</td>";
        echo "<td>".$row['username']."</td>";
        echo "<td>".$row['role']."</td>";
        echo "<td>".$row['ip_address']."</td>";
        echo "<td>".$row['user_agent']."</td>";
        echo "<td>".$row['login_time']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>ไม่มีข้อมูล</td></tr>";
}
$conn->close();
?>
</table>
</body>
</html>
