<?php

$mysqli = new mysqli("localhost", "root", "", "healthyme_db");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// เพิ่มโปรแกรม
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image = $_POST['image'];
    $video_url = $_POST['video_url'];
    
    $stmt = $mysqli->prepare("INSERT INTO programs (title, description, image, video_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $image, $video_url);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_program.php");
}

// ลบโปรแกรม
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $mysqli->prepare("DELETE FROM programs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_program.php");
}

// ดึงข้อมูลทั้งหมด
$result = $mysqli->query("SELECT * FROM programs");

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin โปรแกรมออกกำลังกาย | HealthyMe</title>
<style>
:root {
    --primary-color: #8B5CF6; /* ม่วง */
    --secondary-color: #ffffff; /* ขาว */
    --card-shadow: rgba(139, 92, 246, 0.2);
    --danger-color: #e91e63;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f0ff;
    margin: 20px;
}

h1, h2 {
    color: var(--primary-color);
}

form {
    background: var(--secondary-color);
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 20px var(--card-shadow);
    margin-bottom: 30px;
    max-width: 600px;
}

input[type=text], textarea {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus, textarea:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 8px var(--card-shadow);
    outline: none;
}

button, .btn {
    padding: 10px 15px;
    background-color: var(--primary-color);
    color: var(--secondary-color);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 6px 15px var(--card-shadow);
    transition: 0.3s;
    text-decoration: none;
}

button:hover, .btn:hover {
    background-color: #a97bfa;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px var(--card-shadow);
}

.btn-danger {
    background-color: var(--danger-color);
}

.btn-danger:hover {
    background-color: #c2185b;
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
    text-align: left;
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

<h1>จัดการโปรแกรมออกกำลังกาย</h1>

<h2>เพิ่มโปรแกรมใหม่</h2>
<form method="post">
    <input type="text" name="title" placeholder="ชื่อโปรแกรม" required>
    <textarea name="description" placeholder="คำอธิบาย" required></textarea>
    <input type="text" name="image" placeholder="ชื่อไฟล์รูป (เช่น img1.jpg)" required>
    <input type="text" name="video_url" placeholder="URL วิดีโอ" required>
    <button type="submit" name="add" class="btn">เพิ่มโปรแกรม</button>
</form>

<h2>รายการโปรแกรมทั้งหมด</h2>
<table>
<tr>
    <th>ID</th>
    <th>ชื่อโปรแกรม</th>
    <th>คำอธิบาย</th>
    <th>รูปภาพ</th>
    <th>URL วิดีโอ</th>
    <th>จัดการ</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['description'] ?></td>
    <td><?= $row['image'] ?></td>
    <td><?= $row['video_url'] ?></td>
    <td>
        <a href="admin_program_edit.php?id=<?= $row['id'] ?>" class="btn">แก้ไข</a> <br> 
    </br>

        <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('ต้องการลบโปรแกรมนี้หรือไม่?')">ลบ</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
