<?php
if (!isset($_GET['id'])) {
    die("ไม่พบหมายเลขคำสั่งซื้อ");
}

$order_id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ขอบคุณสำหรับการสั่งซื้อ</title>
    <link rel="icon" type="image/png" href="homecafe.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f9f5f0;
            color: #4b3f32;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url('cafe.jpeg');
            background-size: cover;
            background-position: center;
            opacity: 0.08;
            z-index: -1;
        }

        .thank-box {
            max-width: 600px;
            margin: 80px auto;
            background: #fff8f0;
            padding: 45px 40px;
            border-radius: 28px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.12);
            text-align: center;
        }

        .thank-icon {
            font-size: 75px;
            color: #a87c55;
        }

        .btn-cafe {
            background-color: #a87c55;
            color: #fff;
            padding: 13px 25px;
            border-radius: 14px;
            border: none;
            transition: 0.25s;
            font-size: 1.1rem;
        }

        .btn-cafe:hover {
            background-color: #8b6547;
            transform: translateY(-2px);
        }

        h2, h4 {
            color: #5c4033;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="thank-box">

        <div class="thank-icon">✔</div>

        <h2 class="mt-3">ขอบคุณสำหรับการสั่งซื้อ!</h2>
        <p class="mt-3" style="font-size: 1.2rem;">
            ระบบได้รับคำสั่งซื้อของคุณเรียบร้อยแล้ว
        </p>

        <h4 class="mt-4">
            หมายเลขคำสั่งซื้อของคุณคือ  
            <span class="text-success fw-bold">#<?php echo $order_id; ?></span>
        </h4>

        <p class="mt-3">โปรดรอทางร้านดำเนินการ 😊</p>

        <a href="index3.php" class="btn-cafe mt-4 d-block">
            ← กลับไปหน้าแรก
        </a>

    </div>
</div>

</body>
</html>
