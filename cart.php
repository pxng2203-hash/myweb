<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $newQty) {
        if ($newQty > 0) {
            $_SESSION['cart'][$id]['qty'] = $newQty;
        }
    }
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า</title>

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
            opacity: 0.06;
            z-index: -1;
        }

        .cart-box {
            max-width: 900px;
            margin: 50px auto;
            background: #FFF9F2;
            padding: 35px;
            border-radius: 35px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.12);
        }

        .cart-item {
            background: #ffffff;
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.06);
        }

        .cart-item img {
            width: 120px;
            height: 100px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0px 5px 12px rgba(0,0,0,0.10);
        }

        .btn-cafe {
            background-color: #C5B39E;
            color: white;
            padding: 12px;
            border-radius: 25px;
            border: none;
            width: 100%;
            font-size: 1.08rem;
            box-shadow: 0px 6px 12px rgba(0,0,0,0.15);
            transition: 0.25s;
        }
        .btn-cafe:hover {
            background-color: #B19F8D;
            transform: translateY(-2px);
        }

        .btn-remove {
            background-color: #D97A7A;
            color: white;
            border-radius: 14px;
            border: none;
            padding: 8px 14px;
            transition: 0.2s;
        }
        .btn-remove:hover {
            background-color: #C26969;
        }

        .total-box {
            background: #FFEFE2;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.08);
        }

        .qty-input {
            width: 80px;
            border-radius: 14px;
            border: 2px solid #D8C6B4;
            padding: 7px;
            text-align: center;
            font-size: 1rem;
        }

        .btn-next {
            padding: 12px 20px;
            font-size: 1.1rem;
            border-radius: 20px;
        }

        .btn-success {
            background-color: #79c27b !important;
            border: none;
            color: white;
        }
        .btn-success:hover {
            background-color: #68b169 !important;
        }

        .btn-warning {
            background-color: #E5D8C6 !important;
            border: none;
            color: #5C4B3C;
        }
        .btn-warning:hover {
            background-color: #D6C7B4 !important;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="cart-box">

        <h2 class="text-center mb-4">🛒 ตะกร้าสินค้า</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success text-center fw-bold">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']); 
                ?>
            </div>
        <?php endif; ?>

        <?php if (empty($_SESSION['cart'])): ?>

            <p class="text-center" style="font-size: 1.15rem;">ยังไม่มีสินค้าในตะกร้า</p>
            <div class="text-center">
                <a href="index3.php" class="btn-cafe mt-3" style="width: auto; padding: 10px 25px;">
                    กลับไปเลือกสินค้า
                </a>
            </div>

        <?php else: ?>

        <form method="post">
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $item):
                $sum = $item['price'] * $item['qty'];
                $total += $sum;
            ?>

            <div class="cart-item row">
                <div class="col-md-3">
                    <img src="<?php echo $item['image']; ?>" alt="">
                </div>

                <div class="col-md-6">
                    <h5 class="fw-semibold"><?php echo $item['name']; ?></h5>
                    <p class="text-muted">ราคา: <strong><?php echo number_format($item['price'], 2); ?></strong> บาท</p>

                    <label>จำนวน:</label>
                    <input type="number" name="qty[<?php echo $id; ?>]"
                           value="<?php echo $item['qty']; ?>" 
                           min="1" class="qty-input">
                </div>

                <div class="col-md-3 text-end">
                    <p><strong><?php echo number_format($sum,2); ?></strong> บาท</p>
                    <a href="cart.php?remove=<?php echo $id; ?>" class="btn-remove">ลบ</a>
                </div>
            </div>

            <?php endforeach; ?>

            <button name="update" class="btn-cafe mt-3">อัปเดตจำนวนสินค้า</button>
        </form>

        <div class="total-box mt-4 text-center">
            <h4>ราคารวมทั้งหมด</h4>
            <h2 class="text-success fw-bold" style="font-size: 2rem;">
                <?php echo number_format($total, 2); ?> บาท
            </h2>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="checkout.php" class="btn btn-success btn-next w-50 me-2">✔ ยืนยันคำสั่งซื้อ</a>
            <a href="index3.php" class="btn btn-warning btn-next w-50 ms-2">เลือกสินค้าเพิ่ม</a>
        </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
