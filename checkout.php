<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Coffee Cafe</title>
    <link rel="icon" type="image/png" href="homecafe.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Prompt", sans-serif;
            background-color: #f9f5f0;
            color: #4b3f32;
        }

        body::before {
            content: "";
            position: fixed;
            top:0; left:0;
            width:100%; height:100%;
            background-image: url('cafe.jpeg');
            background-size: cover;
            background-position: center;
            opacity: 0.07;
            z-index: -1;
        }

        .checkout-box {
            max-width: 900px;
            margin: 40px auto;
            background: #fff8f0;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h2, h4 {
            color: #5c4033;
        }

        .summary-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .order-item {
            border-bottom: 1px dashed #d8c3b0;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        input, textarea {
            border-radius: 12px !important;
            border: 1px solid #d2b8a3 !important;
        }

        .btn-cafe {
            background-color: #a87c55;
            color: white;
            padding: 13px;
            border-radius: 13px;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-cafe:hover {
            background-color: #8b6547;
            transform: translateY(-2px);
        }

        .btn-back {
            background-color: #d97a7a;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 12px;
            width: 100%;
        }
    </style>

</head>
<body>

<div class="container">
    <div class="checkout-box">

        <h2 class="text-center mb-4">📦 ยืนยันคำสั่งซื้อ</h2>

        <form action="order_process_checkout.php" method="POST">

            <h4>ข้อมูลลูกค้า</h4>

            <div class="mb-3">
                <label class="form-label">ชื่อผู้สั่ง</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input type="text" name="customer_phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ที่อยู่สำหรับจัดส่ง</label>
                <textarea name="customer_address" class="form-control" rows="3" required></textarea>
            </div>

            <hr class="my-4">

            <h4 class="mb-3">🛒 รายการสั่งซื้อ</h4>

            <div class="summary-box">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="order-item">
                        <strong><?php echo $item['name']; ?></strong><br>
                        จำนวน: <?php echo $item['qty']; ?> × 
                        <?php echo number_format($item['price'], 2); ?> บาท

                        <div class="text-end">
                            <strong><?php echo number_format($item['qty'] * $item['price'], 2); ?> บาท</strong>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-4">
                    <h4>🔶 ชำระเงินด้วย QR Code</h4>
                    <img src="qrcode.jpg" alt="QR Code" class="img-fluid" 
                         style="max-width:250px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
                </div>

                <h3 class="text-center mt-3 text-success">
                    รวมทั้งหมด: <?php echo number_format($total, 2); ?> บาท
                </h3>
            </div>

            <input type="hidden" name="total_price" value="<?php echo $total; ?>">

            <button class="btn-cafe w-100 mt-4" type="submit">
                ✔ ยืนยันคำสั่งซื้อ
            </button>

            <a href="cart.php" class="btn-back w-100 mt-2">← กลับไปยังตะกร้า</a>
        </form>

    </div>
</div>

</body>
</html>
