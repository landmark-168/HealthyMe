<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "healthyme_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM programs ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>โปรแกรมออกกำลังกาย | HealthyMe</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;600;700&display=swap');
body { margin:0; font-family:'Prompt',sans-serif; background:#f7f3fc; color:#4b0082; }
.navbar { background:#fff; display:flex; justify-content:space-between; align-items:center; padding:12px 24px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border-radius:0 0 12px 12px; position:sticky; top:0; z-index:1000; }
.navbar .logo span{ font-weight:700; font-size:20px; color:#6a1b9a; }
.navbar .menu a{text-decoration:none; color:#4b0082; font-weight:600; padding:6px 12px; border-radius:6px; transition:0.3s;}
.navbar .menu a:hover{ background:#f3e5f5; color:#9c27b0; }
h1{ text-align:center; color:#6a1b9a; margin:40px 0 30px; }
.programs{ display:grid; grid-template-columns:repeat(3,1fr); gap:20px; padding:0 20px 50px; max-width:1200px; margin:auto; }
.card{ background:#fff; border-radius:16px; box-shadow:0 8px 20px rgba(150,123,182,0.15); overflow:hidden; transition:transform 0.3s, box-shadow 0.3s; }
.card:hover{ transform:scale(1.03); box-shadow:0 12px 25px rgba(150,123,182,0.25); }
.card img{ width:100%; height:180px; object-fit:cover; border-bottom:2px solid #d1c4e9; }
.card-content{ padding:15px; }
.card-title{ font-size:20px; font-weight:bold; margin-bottom:12px; color:#4b0082; }
.btn{ background:linear-gradient(90deg,#ba68c8,#9c27b0); color:#fff; padding:10px 18px; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
.btn:hover{ transform:translateY(-2px); box-shadow:0 6px 12px rgba(150,123,182,0.3); }
.modal{ display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; }
.modal-content{ background:#f3e5f5; padding:30px; max-width:600px; width:90%; border-radius:16px; position:relative; box-shadow:0 8px 25px rgba(150,123,182,0.35); }
.close{ position:absolute; top:10px; right:15px; font-size:26px; color:#4b0082; cursor:pointer; }
iframe{ width:100%; height:315px; border-radius:12px; margin-top:15px; }

/* Responsive */
@media(max-width:992px){ .programs{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px){ .programs{ grid-template-columns:1fr; } .card img{ height:150px; } }
</style>
</head>
<body>

<div class="navbar">
  <div class="logo"><span>HealthyMe</span></div>
  <div class="menu">
    <a href="home.php">หน้าแรก</a>
    <a href="Food.php">อาหาร</a>
    <a href="โปรแกรมออกกำลังกาย.php">โปรแกรมออกกำลังกาย</a>
    <a href="Contact Us.html">Contact Us</a>
    <a href="About Us.html">About Us</a>
  </div>
</div>

<h1>โปรแกรมออกกำลังกาย</h1>
<div class="programs">
<?php while($row = $result->fetch_assoc()): 
    // แปลง URL ของ YouTube ให้ใช้ embed
    parse_str(parse_url($row['video_url'], PHP_URL_QUERY), $yt);
    $video_id = $yt['v'] ?? '';
?>
    <div class="card">
        <img src="img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
        <div class="card-content">
            <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
            <button class="btn" onclick="openModal('modal<?php echo $row['id']; ?>')">ดูรายละเอียด & วิดีโอ</button>
        </div>
    </div>

    <div class="modal" id="modal<?php echo $row['id']; ?>">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modal<?php echo $row['id']; ?>')">&times;</span>
            <h2><?php echo htmlspecialchars($row['title']); ?></h2>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <?php if($video_id): ?>
                <iframe src="https://www.youtube.com/embed/<?php echo $video_id; ?>" allowfullscreen></iframe>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; ?>
</div>

<script>
function openModal(id){ document.getElementById(id).style.display='flex'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }
window.onclick = function(event){
  document.querySelectorAll('.modal').forEach(modal=>{
    if(event.target===modal){ modal.style.display='none'; }
  });
}
</script>

</body>
</html>
