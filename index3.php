<?php
include 'confing.php'; 
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Coffee Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="assets/js/script.js"></script>
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="homecafe.png">
<style>
    

    body {
        font-family: 'Prompt', sans-serif;
        background-color: #F7F4EE;
        color: #5C4B3C;
    }

    body::before {
        content: "";
        position: fixed;
        top:0; left:0;
        width:100%; height:100%;
        background-image: url('cafe.jpeg');
        background-size: cover;
        background-position: center;
        opacity: 0.06;
        z-index: -1;
    }

    .navbar {
        background-color: #E5D8C6;
        backdrop-filter: blur(10px);
    }
    .navbar-brand, .nav-link {
        color: #5C4B3C !important;
        font-weight: 600;
    }
    .nav-link:hover { color: #8A7865 !important; }

    .hero {
        text-align: center;
        padding: 140px 20px 120px;
    }
    .hero h1 {
        font-size: 3.3rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #5C4B3C;
    }
    .hero p {
        font-size: 1.2rem;
        color: #8A7865;
    }

    .btn-hero {
        background-color: #D6C4AE;
        border: none;
        color: #5C4B3C;
        padding: 12px 28px;
        border-radius: 30px;
        font-size: 17px;
        margin-top: 20px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.12);
        transition: 0.3s;
    }
    .btn-hero:hover {
        background-color: #C5B39E;
        transform: translateY(-2px);
    }

    .menu-section {
        background-color: #F9F7F2;
        border-radius: 40px 40px 0 0;
        padding-top: 80px;
    }

    .menu-filter {
        display: flex;
        overflow-x: auto;
        gap: 12px;
        padding: 10px 0;
        justify-content: center;
        scrollbar-width: none;
    }
    .menu-filter::-webkit-scrollbar { display: none; }

    .menu-filter button {
        background: #E5D8C6;
        border: none;
        padding: 10px 22px;
        white-space: nowrap;
        border-radius: 25px;
        color: #5C4B3C;
        font-size: 15px;
        transition: 0.25s;
        box-shadow: 0px 3px 8px rgba(0,0,0,0.08);
    }
    .menu-filter button:hover {
        background: #D8C6B4;
    }
    .menu-filter .active {
        background: #C5B39E;
        color: #fff;
    }

    .menu-card {
        border-radius: 25px;
        overflow: hidden;
        background-color: #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        padding: 20px;
        text-align: center;
        transition: 0.25s;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 26px rgba(0,0,0,0.15);
    }

    .menu-card img {
        border-radius: 18px;
        width: 100%;
        height: 200px;
        object-fit: cover;
        margin-bottom: 12px;
    }

    .menu-card h5 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #5C4B3C;
    }

    .menu-card p {
        color: #86756A;
    }

    .menu-card .btn {
        border-radius: 25px;
        padding: 8px 20px;
        border-color: #C5B39E;
        color: #5C4B3C;
    }
    .menu-card .btn:hover {
        background-color: #C5B39E;
        color: #fff;
    }

    footer {
        background-color: #E5D8C6;
        padding: 25px;
        color: #5C4B3C;
        margin-top: 40px;
    }
    .user-popup-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.45);
        backdrop-filter: blur(4px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 99999;
    }
    .user-popup-box {
        width: 430px;
        max-height: 90vh;
        overflow-y: auto;
        background: #F7F3ED;
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.25);
        animation: fadeIn .3s ease;
    }

    @keyframes fadeIn {
        from { opacity:0; transform: scale(.9); }
        to   { opacity:1; transform: scale(1); }
    }

    .user-tabs {
        display: flex;
        background: #E5D8C6;
        border-radius: 10px;
        overflow: hidden;
    }

    .user-tabs button {
        flex: 1;
        padding: 12px;
        border: none;
        background: transparent;
        font-weight: 600;
        color: #5C4B3C;
    }

    .user-tabs button.active {
        background: #C5B39E;
        color: #fff;
    }

    .user-row {
        display: flex;
        align-items: center;
        gap: 12px;
        background: white;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .user-row img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #E5D8C6;
    }

    .user-info {
        line-height: 1.3;
    }
    .user-card {
        display: flex;
        align-items: center;
        background: #fff;
        padding: 14px;
        border-radius: 14px;
        margin-bottom: 12px;
        box-shadow: 0 5px 16px rgba(0,0,0,0.1);
        gap: 16px;
        position: relative;
    }

    .user-img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        background: #eee;
    }

    .user-info {
        flex-grow: 1;
        color: #5C4B3C;
        font-size: 0.95rem;
    }

    .uid {
        font-weight: 600;
        margin-bottom: 4px;
    }

    .user-actions {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .btn-edit, .btn-delete {
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        color: white;
    }

    .btn-edit {
        background: #4ea3ff;
    }

    .btn-delete {
        background: #ff5c5c;
    }
    .profile-left-box {
        position: fixed;
        left: 20px;
        top: 90px;
        width: 220px;
        background: #ffffffd9;
        padding: 20px;
        border-radius: 18px;
        box-shadow: 0px 8px 26px rgba(0,0,0,0.12);
        text-align: center;
        z-index: 9999;
        backdrop-filter: blur(6px);
    }

    .profile-left-box img {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #d4c1a6;
        margin-bottom: 10px;
    }

    .profile-left-box h5 {
        font-weight: 600;
        color: #5C4B3C;
        margin-bottom: 5px;
    }

    .profile-left-box p {
        color: #8A7865;
        margin-bottom: 15px;
    }
    .profile-left-box {
        position: fixed;
        left: 20px;
        top: 90px;
        width: 220px;
        background: #ffffffd9;
        padding: 20px;
        border-radius: 18px;
        box-shadow: 0px 8px 26px rgba(0,0,0,0.12);
        text-align: center;
        z-index: 9999;
        backdrop-filter: blur(6px);
        transform: translateX(-260px);
        transition: 0.35s ease;
    }
    .profile-left-box.open {
        transform: translateX(0);
    }

</style>
</head>
<body>

<?php
if (isset($_SESSION['user_id'])) {

    $uid = $_SESSION['user_id'];

    $sql_u = mysqli_query($conn, "SELECT fullname, username, profile FROM user_ WHERE id='$uid'");

    if ($sql_u && mysqli_num_rows($sql_u) > 0) {
        $userInfo = mysqli_fetch_assoc($sql_u);
    } else {
        $userInfo = null;
    }

    $profileImg = "default.png";
    if ($userInfo && !empty($userInfo['profile']) && file_exists("uploads/" . $userInfo['profile'])) {
        $profileImg = $userInfo['profile'];
    }
?>
    <div class="profile-left-box">
        <img src="uploads/<?= $profileImg ?>" alt="profile">

        <h5><?= $userInfo ? htmlspecialchars($userInfo['fullname']) : "ไม่พบข้อมูล" ?></h5>
        <p>@<?= $userInfo ? htmlspecialchars($userInfo['username']) : "unknown" ?></p>
        <a href="user_orders.php" class="btn btn-outline-dark w-100 mb-2">ออเดอร์ของฉัน</a>
        <a href="edit_user1.php?id=<?= $uid ?>" class="btn btn-outline-dark w-100 mb-2">แก้ไขโปรไฟล์</a>
        <a href="index.php" class="btn btn-outline-dark w-100 mb-2">ออกจากระบบ</a>
    </div>

<?php } ?>

<nav class="navbar navbar-expand-lg">   

    <button onclick="toggleProfileBox()" 
        style="position: fixed; top: 10px; left: 30px; z-index:10000;" 
        class="btn btn-outline-dark">
    ☰
    </button>

    <div class="container">
        <a class="navbar-brand" href="#">Coffee Cafe</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#menu">เมนู</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">เกี่ยวกับเรา</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">ติดต่อ</a></li>
            </ul>
        </div>
    </div>
</nav>


<div class="user-popup-bg" id="userPopup">
    <div class="user-popup-box">

        <h3 class="text-center mb-3">
            <i class="bi bi-people-fill"></i> รายชื่อผู้ใช้งาน
        </h3>
    
        <div class="user-tabs">
            <button class="active" onclick="switchTab('all')">ทั้งหมด</button>
            <button onclick="switchTab('username')">Username</button>
            <button onclick="switchTab('full')">ข้อมูลเต็ม</button>
        </div>

        <div id="tab-all" class="user-content">
            <?php
            $u = mysqli_query($conn, "SELECT * FROM user ORDER BY id ASC");
            while($row = mysqli_fetch_assoc($u)){
                $img = (!empty($row['profile']) && file_exists("uploads/" . $row['profile']))
                       ? $row['profile']
                       : "default.png";
            ?>
                <div class="user-card">
                    <img src="uploads/<?= $img ?>" class="user-img">
                    <div class="user-info">
                        <div class="uid">ID: <?= $row['id'] ?></div>
                        <div>@<?= $row['username'] ?></div>
                    </div>
            <center>
                    <div class="user-actions">
                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn-edit">แก้ไข</a>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('ต้องการลบผู้ใช้นี้จริงหรือไม่?');">
                           ลบ
                        </a>
                    </div>
            </center>
                </div>
            <?php } ?>
        </div>

        <div id="tab-username" class="user-content" style="display:none;">
            <?php
            $u = mysqli_query($conn, "SELECT * FROM user ORDER BY id ASC");
            while($row = mysqli_fetch_assoc($u)){
                $img = (!empty($row['profile']) && file_exists("uploads/" . $row['profile']))
                       ? $row['profile']
                       : "default.png";
            ?>
                <div class="user-card">
                    <img src="uploads/<?= $img ?>" class="user-img">
                    <div class="user-info">@<?= $row['username'] ?></div>
        <center>
                    <div class="user-actions">
                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn-edit">แก้ไข</a>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('ต้องการลบผู้ใช้นี้จริงหรือไม่?');">
                           ลบ
                        </a>
                    </div>
        </center>
                </div>
            <?php } ?>
        </div>

        <div id="tab-full" class="user-content" style="display:none;">
            <?php
            $u = mysqli_query($conn, "SELECT * FROM user ORDER BY id ASC");
            while($row = mysqli_fetch_assoc($u)){
                $img = (!empty($row['profile']) && file_exists("uploads/" . $row['profile']))
                       ? $row['profile']
                       : "default.png";
            ?>
                <div class="user-card">
                    <img src="uploads/<?= $img ?>" class="user-img">
                    <div class="user-info">
                        <div class="uid"><b>ID:</b> <?= $row['id'] ?></div>
                        <b>Username:</b> <?= $row['username'] ?><br>
                        <b>ชื่อ-นามสกุล:</b> <?= $row['fullname'] ?><br>
                        <b>ที่อยู่:</b> <?= $row['address'] ?>
                    </div>
                <center>
                    <div class="user-actions">
                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn-edit">แก้ไข</a>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('ต้องการลบผู้ใช้นี้จริงหรือไม่?');">
                           ลบ
                        </a>
                    </div>
                </center>
                </div>
            <?php } ?>
        </div>

        <div class="text-center mt-3">
            <button class="btn btn-warning" onclick="closeUserPopup()">ปิด</button>
        </div>

    </div>
</div>


<section class="hero">
    <h1>☕ Welcome to Coffee Cafe ☕</h1>
    <p>คาเฟ่สไตล์อบอุ่น รสชาติกลมกล่อม พร้อมบรรยากาศผ่อนคลาย</p>
    <a href="#menu" class="btn btn-hero">ดูเมนูของเรา</a>
</section>

<section id="menu" class="menu-section section">
    <div class="container">
        <h2 class="text-center mb-4">MENU</h2>

        <div class="menu-filter">
            <button class="active" onclick="filterMenu('all')">🌟 ทั้งหมด</button>
            <button onclick="filterMenu('cake')">🎂 เค้ก</button>
            <button onclick="filterMenu('food')">🍽️ อาหาร</button>
            <button onclick="filterMenu('drink')">🥤 เครื่องดื่ม</button>
        </div>

        <div class="menu-group cake">
            <h3>🎂 เค้ก</h3>
            <div class="row g-4 mb-5">
                <?php
                $cake = mysqli_query($conn, "SELECT * FROM products WHERE category='cake'");
                while($row = mysqli_fetch_assoc($cake)){
                ?>
                <div class="col-md-4">
                    <div class="menu-card">
                        <img src="<?= $row['image'] ?>" alt="">
                        <h5><?= $row['name'] ?></h5>
                        <p><?= $row['description'] ?></p>
                        <p><strong><?= number_format($row['price'],2) ?> บาท</strong></p>
                        <a href="order.php?id=<?= $row['id'] ?>" class="btn btn-outline-dark">สั่งสินค้า</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <div class="menu-group food">
            <h3>🍽 เมนูอาหาร</h3>
            <div class="row g-4 mb-5">
                <?php
                $food = mysqli_query($conn, "SELECT * FROM products WHERE category='food'");
                while($row = mysqli_fetch_assoc($food)){
                ?>
                <div class="col-md-4">
                    <div class="menu-card">
                        <img src="<?= $row['image'] ?>" alt="">
                        <h5><?= $row['name'] ?></h5>
                        <p><?= $row['description'] ?></p>
                        <p><strong><?= number_format($row['price'],2) ?> บาท</strong></p>
                        <a href="order.php?id=<?= $row['id'] ?>" class="btn btn-outline-dark">สั่งสินค้า</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <div class="menu-group drink">
            <h3>🥤 เมนูเครื่องดื่ม</h3>
            <div class="row g-4">
                <?php
                $drink = mysqli_query($conn, "SELECT * FROM products WHERE category='drink'");
                while($row = mysqli_fetch_assoc($drink)){
                ?>
                <div class="col-md-4">
                    <div class="menu-card">
                        <img src="<?= $row['image'] ?>" alt="">
                        <h5><?= $row['name'] ?></h5>
                        <p><?= $row['description'] ?></p>
                        <p><strong><?= number_format($row['price'],2) ?> บาท</strong></p>
                        <a href="order.php?id=<?= $row['id'] ?>" class="btn btn-outline-dark">สั่งสินค้า</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

    </div>
</section>

<br>

<section id="about" class="section" style="background-color: #fdf5ee; text-align:center;">
    <div class="container">
        <h2 class="mb-4">เกี่ยวกับเรา</h2>
        <p>Coffee Cafe ก่อตั้งขึ้นเพื่อมอบประสบการณ์ดี ๆ ...</p>
    </div>
</section>

<section id="contact" class="section" style="background-color:#fff8f0; text-align:center;">
    <div class="container">
        <h2 class="mb-4">ติดต่อเรา</h2>
        <p>โทร: 092-290-6627</p>
    </div>
</section>

<footer>
    <p>&copy; ร้านที่เลิสสุด </p>
</footer>

<script>
function filterMenu(category) {
    let groups = document.querySelectorAll(".menu-group");

    groups.forEach(g => {
        g.style.display = (category === "all" || g.classList.contains(category)) 
            ? "block" 
            : "none";
    });

    document.querySelectorAll(".menu-filter button").forEach(btn => btn.classList.remove("active"));
    event.target.classList.add("active");

    document.getElementById("menu").scrollIntoView({ behavior: "smooth" });
}

function openUserPopup(){
    document.getElementById("userPopup").style.display = "flex";
}

function closeUserPopup(){
    document.getElementById("userPopup").style.display = "none";
}

function switchTab(tab){
    document.querySelectorAll(".user-tabs button").forEach(b => b.classList.remove("active"));
    event.target.classList.add("active");

    document.getElementById("tab-all").style.display = (tab=="all") ? "block" : "none";
    document.getElementById("tab-username").style.display = (tab=="username") ? "block" : "none";
    document.getElementById("tab-full").style.display = (tab=="full") ? "block" : "none";
}

</script>
<script>
function toggleProfileBox() {
    const box = document.querySelector('.profile-left-box');
    box.classList.toggle('open');
}
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>