<?php
session_start();
include 'confing.php';

if (isset($_GET['confirm'])) {
    $order_id = intval($_GET['confirm']);

    // สร้าง array ไว้เก็บออเดอร์ที่ถูกยืนยันแล้ว
    if (!isset($_SESSION['confirmed_orders'])) {
        $_SESSION['confirmed_orders'] = [];
    }

    // เก็บ order_id ลง session
    $_SESSION['confirmed_orders'][] = $order_id;

    $_SESSION['msg'] = "คุณได้ยืนยันสินค้าแล้ว";
    header("Location: user_orders.php");
    exit;
}
if (isset($_GET['delete'])) {
    $order_id = intval($_GET['delete']);

    // ลบรายการสินค้า
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id=$order_id");

    // ลบออเดอร์
    mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");

    $_SESSION['msg'] = "ออเดอร์ #$order_id ถูกยกเลิกแล้ว";
    header("Location: user_orders.php");
    exit;
}


$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 1");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการสั่งซื้อ | Coffee Café Admin</title>
<link rel="icon" type="image/png" href="homecafe.png">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f9f5f0;
        color: #4b3f32;
        margin: 0;
        padding: 0;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image: url('cafe.jpeg');
        background-size: cover;
        background-position: center;
        opacity: 0.08;
        z-index: -1;
    }

    .header {
        background: #a87c55;
        padding: 18px 25px;
        color: white;
        font-size: 22px;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .btn-back {
        background: #fff;
        color: #4b3f32;
        padding: 10px 18px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 500;
        border: 2px solid #d7c5b3;
        transition: 0.25s;
    }
    .btn-back:hover {
        background: #f0e3d6;
        transform: translateY(-2px);
    }

    .wrapper {
        max-width: 900px;
        margin: 40px auto 100px;
        padding: 0 15px;
    }

    .order-card {
        background: #fff8f2;
        border: 2px solid #ddc6ae;
        padding: 22px;
        border-radius: 22px;
        margin-bottom: 30px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.08);
        animation: fadeIn 0.5s ease;
    }

    .order-title {
        background: #b3815a;
        padding: 12px 20px;
        border-radius: 14px;
        color: #fff;
        font-size: 20px;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .btn-confirm {
        background: #14c532cb;
        padding: 7px 16px;
        border-radius: 12px;
        color: #fff;
        text-decoration: none;
        font-size: 15px;
        transition: 0.2s;
    }
    .btn-confirm:hover {
        background: #b7433e;
    }

    .item-box {
        padding-left: 15px;
        border-left: 3px solid #cda98a;
        margin-bottom: 12px;
    }

    .total {
        text-align: right;
        font-size: 18px;
        color: #007f39;
        font-weight: 600;
        border-top: 1px dashed #c9b19a;
        padding-top: 12px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .order-title a.btn-confirm {
    position: relative;
    z-index: 50;
    }

    .order-title {
        position: relative;
        z-index: 20;
    }

    .order-card {
        position: relative;
        z-index: 10;
    }
    

</style>
</head>

<body>

<div class="header">
    📦 รายการสั่งซื้อ
</div>

<div class="wrapper">

    <div style="text-align:center; margin-bottom:25px;">
        <a href="index3.php" class="btn-back">← กลับหน้าแรก</a>
    </div>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success" style="
            background:#d7f4d1; 
            padding:12px 18px;
            border-radius:12px;
            margin-bottom:20px;
            color:#2f6d1d;
            border:1px solid #b2d9a3;">
            <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>
    
    <?php while ($o = mysqli_fetch_assoc($orders)):

    if (isset($_SESSION['confirmed_orders']) && in_array($o['id'], $_SESSION['confirmed_orders'])) {
        continue;
    }
     ?>

    <div class="order-card">

    <div class="order-title">
    ออเดอร์ #<?= $o['id'] ?>

    <div style="display:flex; gap:10px;">

            <a href="?confirm=<?= $o['id'] ?>"
            class="btn-confirm"
            style="background:#28a745;"
            onclick="return confirm('ยืนยันการรับสินค้าออเดอร์นี้หรือไม่?');">
            ✔ ได้รับสินค้าแล้ว
            </a>

            <a href="?delete=<?= $o['id'] ?>"
            class="btn-confirm"
            onclick="return confirm('ต้องการยกเลิกคำสั่งซื้อนี้หรือไม่?');">
            ❌ ยกเลิกคำสั่งซื้อ
            </a>

        </div>
    </div>
    
        <p><b>ชื่อลูกค้า:</b> <?= htmlspecialchars($o['customer_name']) ?></p>
        <p><b>เบอร์โทร:</b> <?= htmlspecialchars($o['customer_phone']) ?></p>
        <p><b>ที่อยู่จัดส่ง:</b> <?= htmlspecialchars($o['customer_address']) ?></p>
        <p><b>เวลาที่สั่ง:</b> <?= $o['order_date'] ?></p>

        <h4 style="margin-top:18px;">🛒 รายการสินค้า</h4>

        <?php
            $items = mysqli_query($conn,
                "SELECT order_items.*, products.name 
                 FROM order_items 
                 JOIN products ON order_items.product_id = products.id 
                 WHERE order_id=" . $o['id']);
        ?>

        <?php while ($i = mysqli_fetch_assoc($items)): ?>
            <div class="item-box">
                ✓ <b><?= $i['name'] ?></b><br>
                จำนวน: <?= $i['quantity'] ?> × <?= number_format($i['price'],2) ?> บาท<br>
                <span style="color:#1a8f44;">รวม: <?= number_format($i['price'] * $i['quantity'], 2) ?> บาท</span>
            </div>
        <?php endwhile; ?>

        <p class="total">💰 รวมทั้งหมด: <?= number_format($o['total_price'], 2) ?> บาท</p>

    </div>

    <?php endwhile; ?>

</div>

</body>
</html>
