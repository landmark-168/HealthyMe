<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "healthyme_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Handle Add
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $name_th = $_POST['name_th'];
    $name_en = $_POST['name_en'];
    $kcal = $_POST['kcal'];
    $size_unit = $_POST['size_unit'];
    $img = $_POST['img'];
    $stmt = $conn->prepare("INSERT INTO foods (name_th, name_en, kcal, size_unit, img) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name_th, $name_en, $kcal, $size_unit, $img);
    $stmt->execute();
    header("Location: admin_food_single.php");
    exit;
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = (int)$_POST['id'];
    $name_th = $_POST['name_th'];
    $name_en = $_POST['name_en'];
    $kcal = $_POST['kcal'];
    $size_unit = $_POST['size_unit'];
    $img = $_POST['img'];
    $stmt = $conn->prepare("UPDATE foods SET name_th=?, name_en=?, kcal=?, size_unit=?, img=? WHERE id=?");
    $stmt->bind_param("ssissi", $name_th, $name_en, $kcal, $size_unit, $img, $id);
    $stmt->execute();
    header("Location: admin_food_single.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM foods WHERE id=$id");
    header("Location: admin_food_single.php");
    exit;
}

// Fetch All
$result = $conn->query("SELECT * FROM foods ORDER BY id DESC");

// Fetch for edit form
$edit_food = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_food = $conn->query("SELECT * FROM foods WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin - จัดการอาหาร</title>
<style>
:root {
    --primary-color: #8B5CF6; /* ม่วง */
    --secondary-color: #ffffff; /* ขาว */
    --card-shadow: rgba(139, 92, 246, 0.2);
    --danger-color: #e91e63; /* แดงสำหรับลบ */
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f0ff;
    padding: 20px;
    margin: 0;
}

h2, h3 {
    color: var(--primary-color);
}

form {
    background: var(--secondary-color);
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 20px var(--card-shadow);
    margin-bottom: 30px;
    max-width: 500px;
}

input[type=text], input[type=number] {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 8px var(--card-shadow);
    outline: none;
}

button {
    padding: 10px 15px;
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
    transform: translateY(-2px);
    box-shadow: 0 10px 25px var(--card-shadow);
}

a.button, a.delete {
    padding: 6px 12px;
    border-radius: 10px;
    color: var(--secondary-color);
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    margin-right: 5px;
    box-shadow: 0 4px 12px var(--card-shadow);
    transition: 0.3s;
}

a.button {
    background-color: var(--primary-color);
}

a.button:hover {
    background-color: #a97bfa;
    transform: translateY(-2px);
}

a.delete {
    background-color: var(--danger-color);
}

a.delete:hover {
    background-color: #c2185b;
    transform: translateY(-2px);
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

img {
    max-width: 50px;
    border-radius: 8px;
}
</style>

</head>
<body>

<h2>จัดการรายการอาหาร</h2>

<!-- Add/Edit Form -->
<h3><?php echo $edit_food ? 'แก้ไขอาหาร' : 'เพิ่มอาหารใหม่'; ?></h3>
<form method="post">
    <input type="hidden" name="action" value="<?php echo $edit_food ? 'edit' : 'add'; ?>">
    <?php if($edit_food): ?>
        <input type="hidden" name="id" value="<?php echo $edit_food['id']; ?>">
    <?php endif; ?>
    ชื่อไทย: <input type="text" name="name_th" required value="<?php echo $edit_food ? htmlspecialchars($edit_food['name_th']) : ''; ?>"><br>
    ชื่ออังกฤษ: <input type="text" name="name_en" required value="<?php echo $edit_food ? htmlspecialchars($edit_food['name_en']) : ''; ?>"><br>
    แคลอรี่: <input type="number" name="kcal" required value="<?php echo $edit_food ? $edit_food['kcal'] : ''; ?>"><br>
    ขนาด/หน่วย: <input type="text" name="size_unit" required value="<?php echo $edit_food ? htmlspecialchars($edit_food['size_unit']) : ''; ?>"><br>
    รูปภาพ (URL): <input type="text" name="img" value="<?php echo $edit_food ? htmlspecialchars($edit_food['img']) : ''; ?>"><br>
    <button type="submit"><?php echo $edit_food ? 'บันทึกการแก้ไข' : 'เพิ่มอาหาร'; ?></button>
    <?php if($edit_food): ?>
        <a href="admin_food_single.php"><button type="button">ยกเลิก</button></a>
    <?php endif; ?>
</form>

<!-- Food Table -->
<table>
<tr>
<th>ID</th>
<th>ชื่อไทย</th>
<th>ชื่ออังกฤษ</th>
<th>แคลอรี่</th>
<th>ขนาด/หน่วย</th>
<th>รูป</th>
<th>จัดการ</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name_th']); ?></td>
<td><?php echo htmlspecialchars($row['name_en']); ?></td>
<td><?php echo $row['kcal']; ?></td>
<td><?php echo htmlspecialchars($row['size_unit']); ?></td>
<td><?php echo $row['img'] ? '<img src="'.$row['img'].'">' : ''; ?></td>
<td>
    <a href="?edit=<?php echo $row['id']; ?>" class="button">แก้ไข</a>
    <a href="?delete=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('ลบอาหารนี้จริงหรือไม่?');">ลบ</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
