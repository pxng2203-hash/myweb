<?php
session_start();
include 'confing.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if(!isset($_GET['id'])){
    die("ไม่พบข้อมูลสินค้า");
}

$id = $_GET['id'];

$sql = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($sql);

if(!$product){
    die("สินค้าไม่ถูกต้อง");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สั่งสินค้า - <?php echo $product['name']; ?></title>
    <link rel="icon" type="image/png" href="homecafe.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Pretendard', sans-serif;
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
            opacity: 0.08;
            z-index: -1;
        }

        .order-container {
            max-width: 700px;
            margin: 60px auto;
            background: #FFF9F2;
            padding: 40px;
            border-radius: 35px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.12);
        }

        .order-img {
            width: 100%;
            border-radius: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        h2, h3, h4 {
            color: #5C4B3C;
            font-weight: 600;
        }

        .btn-cafe {
            background-color: #C5B39E;
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 1.1rem;
            transition: 0.3s;
            box-shadow: 0px 5px 12px rgba(0,0,0,0.15);
        }
        .btn-cafe:hover {
            background-color: #B19F8D;
            transform: translateY(-2px);
        }

        .qty-input {
            border-radius: 20px;
            border: 2px solid #D8C6B4;
            padding: 10px;
            font-size: 1.1rem;
        }

        .back-btn {
            background-color: #E5D8C6;
            color: #5C4B3C;
        }
        .back-btn:hover {
            background-color: #D6C7B4;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="order-container">

        <h2 class="text-center mb-4">🧾 สั่งสินค้า</h2>

        <img src="<?php echo $product['image']; ?>" class="order-img" alt="">

        <h3 class="mt-4"><?php echo $product['name']; ?></h3>
        <p style="font-size: 1.08rem; color:#7A6A5A;"><?php echo $product['description']; ?></p>

        <h4 class="text-success mb-3">💸 ราคา: <?php echo number_format($product['price'],2); ?> บาท</h4>

        <form action="order_process.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

            <label class="form-label fw-semibold mb-1">จำนวนที่ต้องการ</label>
            <input type="number" name="qty" value="1" min="1" class="form-control qty-input" required>

            <button type="submit" class="btn-cafe w-100 mt-4">
                ✔ เพิ่มลงตะกร้า
            </button>
        </form>

        <a href="index.php" class="btn-cafe back-btn w-100 mt-4">
            ⬅ กลับหน้าหลัก
        </a>

    </div>
</div>

</body>
</html>
