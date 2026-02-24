<?php
include 'confing.php'; 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Cafe</title>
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
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg">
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
                <li class="nav-item"><a class="nav-link" href="loginUser.php">Login User</a></li>
                <li class="nav-item"><a class="nav-link" href="Login.php">Login Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <h1>☕ Welcome to Coffee Cafe ☕</h1>
    <p>คาเฟ่สไตล์อบอุ่น รสชาติกลมกล่อม พร้อมบรรยากาศผ่อนคลาย</p>
    <a href="#menu" class="btn btn-hero">ดูเมนูของเรา</a>
</section>

<section id="menu" class="menu-section section">
    <div class="container">
        <h2 class="text-center mb-4">MENU</h2>

        <div class="menu-filter">
            <button class="active" onclick="filterMenu('all')">
                <span class="category-icon">🌟</span> ทั้งหมด
            </button>

            <button onclick="filterMenu('cake')">
                <span class="category-icon">🎂</span> เค้ก
            </button>

            <button onclick="filterMenu('food')">
                <span class="category-icon">🍽️</span> อาหาร
            </button>

            <button onclick="filterMenu('drink')">
                <span class="category-icon">🥤</span> เครื่องดื่ม
            </button>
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
        if(category === "all") {
            g.style.display = "block";
        } else {
            g.style.display = g.classList.contains(category) ? "block" : "none";
        }
    });

    document.querySelectorAll(".menu-filter button").forEach(btn => btn.classList.remove("active"));
    event.target.classList.add("active");

    document.getElementById("menu").scrollIntoView({ behavior: "smooth" });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
