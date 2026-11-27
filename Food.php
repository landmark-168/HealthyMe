<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "healthyme_db";

// เชื่อมฐานข้อมูล
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination
$limit = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_sql = '';
$params = [];
$param_types = '';

if ($search) {
    $search_sql = "WHERE name_th LIKE ? OR name_en LIKE ? OR kcal LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like];
    $param_types = "sss";
}

// Query data
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM foods $search_sql LIMIT $start, $limit");
    $stmt->bind_param($param_types, ...$params);
} else {
    $stmt = $conn->prepare("SELECT * FROM foods LIMIT $start, $limit");
}

$stmt->execute();
$result = $stmt->get_result();

// Count total rows
if ($search) {
    $count_sql = "SELECT COUNT(*) as total FROM foods $search_sql";
    $stmt_count = $conn->prepare($count_sql);
    $stmt_count->bind_param($param_types, ...$params);
    $stmt_count->execute();
    $total_result = $stmt_count->get_result();
    $total_row = $total_result->fetch_assoc();
    $stmt_count->close();
} else {
    $total_result = $conn->query("SELECT COUNT(*) as total FROM foods");
    $total_row = $total_result->fetch_assoc();
}
$total_pages = ceil($total_row['total'] / $limit);
?>


<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>อาหารยอดฮิต | HealthyMe</title>
<link rel="icon" type="image/png" href="img/hhh.png">
<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700&display=swap');

body { margin:0; font-family:'Prompt',sans-serif; background:#f7f3fc; color:#4b0082; }
.navbar {
    background:#fff;
    display:flex; flex-wrap:wrap;
    justify-content:space-between; align-items:center;
    padding:12px 24px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    border-radius:0 0 12px 12px;
    position:sticky; top:0; z-index:1000;
}
.navbar .logo { display:flex; align-items:center; text-decoration:none; }
.navbar .logo img { height:36px; margin-right:12px; }
.navbar .logo span { font-weight:700; font-size:20px; color:#6a1b9a; }
.navbar .menu { display:flex; flex-wrap:wrap; gap:18px; }
.navbar .menu a { text-decoration:none; color:#4b0082; font-weight:600; padding:6px 12px; border-radius:6px; transition:0.3s; }
.navbar .menu a:hover { background:#f3e5f5; color:#9c27b0; }
.navbar .menu img { border-radius:50%; }

/* Container & Title */
.container { max-width:1200px; margin:40px auto; padding:0 20px; }
.topic_title { font-size:28px; text-align:center; margin-bottom:30px; color:#6a1b9a; }

/* Search box */
form { text-align:center; margin-bottom:30px; }
form input[type="text"] {
    padding:10px; width:300px; font-size:16px; border-radius:8px; border:1px solid #ccc; outline:none;
}
form input[type="text"]:focus { border-color:#9c27b0; box-shadow:0 0 5px rgba(156,39,176,0.3); }
form button { background:linear-gradient(90deg,#ba68c8,#9c27b0); color:#fff; padding:10px 20px; font-size:16px; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
form button:hover { transform:translateY(-2px); box-shadow:0 6px 12px rgba(150,123,182,0.3); }

/* Food Grid */
.food-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
.food_card {
    background:#fff;
    border-radius:16px;
    padding:15px;
    box-shadow:0 8px 20px rgba(150,123,182,0.15);
    transition:transform 0.3s ease, box-shadow 0.3s ease;
}
.food_card:hover { transform:scale(1.03); box-shadow:0 12px 25px rgba(150,123,182,0.25); }
.image_wrapper { width:100%; height:150px; overflow:hidden; border-radius:12px; margin-bottom:15px; }
.image_wrapper img { width:100%; height:100%; object-fit:cover; border-radius:12px; }
.food_name { font-size:18px; font-weight:bold; text-align:center; margin-bottom:5px; color:#4b0082; }
.food_en { display:block; font-size:14px; color:#9c27b0; }
.food_detail { text-align:center; font-size:16px; color:#4b0082; }
.food_kcal { font-weight:bold; color:#ba68c8; }
.size_unit { font-size:13px; color:#8e24aa; }

/* Pagination */
.pagination { text-align:center; margin-top:40px; }
.pagination a button { margin:0 5px; }
button:disabled { background:#ccc; cursor:not-allowed; }

/* Responsive */
@media(max-width:992px){ .food-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .food-grid{grid-template-columns:1fr;} }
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

<div class="container">
    <h2 class="topic_title">อาหารยอดฮิต</h2>
    <form method="get">
        <input type="text" name="search" placeholder="ค้นหาอาหารหรือแคลอรี่..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">ค้นหา</button>
    </form>

    <div class="food-grid">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="food_card">
                <div class="image_wrapper">
                    <img src="<?php echo htmlspecialchars($row['img'] ?: 'img/default.png'); ?>" alt="<?php echo htmlspecialchars($row['name_th']); ?>">
                </div>
                <div class="food_name"><?php echo htmlspecialchars($row['name_th']); ?> <span class="food_en"><?php echo htmlspecialchars($row['name_en']); ?></span></div>
                <div class="food_detail">
                    <span class="food_kcal"><?php echo htmlspecialchars($row['kcal']); ?></span> Calories
                    <div class="size_unit">(<?php echo htmlspecialchars($row['size_unit']); ?>)</div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <?php if($page > 1): ?>
            <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>"><button>ก่อนหน้า</button></a>
        <?php else: ?>
            <button disabled>ก่อนหน้า</button>
        <?php endif; ?>

        <span style="margin:0 15px; font-size:16px;">หน้า <?php echo $page; ?> / <?php echo $total_pages; ?></span>

        <?php if($page < $total_pages): ?>
            <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>"><button>ถัดไป</button></a>
        <?php else: ?>
            <button disabled>ถัดไป</button>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
