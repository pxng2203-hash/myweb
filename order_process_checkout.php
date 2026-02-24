<?php
session_start();
include 'confing.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("ตะกร้าสินค้าว่าง ไม่สามารถทำรายการได้");
}

if (
    empty($_POST['customer_name']) ||
    empty($_POST['customer_phone']) ||
    empty($_POST['customer_address']) ||
    !isset($_POST['total_price'])
) {
    die("ข้อมูลไม่ครบ กรุณากรอกให้ครบ");
}

$customer_name    = mysqli_real_escape_string($conn, $_POST['customer_name']);
$customer_phone   = mysqli_real_escape_string($conn, $_POST['customer_phone']);
$customer_address = mysqli_real_escape_string($conn, $_POST['customer_address']);
$total_price      = floatval($_POST['total_price']);

$sql_order = "
    INSERT INTO orders (customer_name, customer_phone, customer_address, total_price, order_date)
    VALUES ('$customer_name', '$customer_phone', '$customer_address', '$total_price', NOW())
";

if (!mysqli_query($conn, $sql_order)) {
    die("เกิดข้อผิดพลาดในการบันทึกคำสั่งซื้อ : " . mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);

foreach ($_SESSION['cart'] as $item) {
    
    $product_id = $item['id'];
    $qty        = $item['qty'];   
    $price      = $item['price']; 

    $sql_item = "
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES ('$order_id', '$product_id', '$qty', '$price')
    ";

    if (!mysqli_query($conn, $sql_item)) {
        die("เกิดข้อผิดพลาดในการบันทึกรายการสินค้า : " . mysqli_error($conn));
    }
}

unset($_SESSION['cart']);

header("Location: thankyou.php?id=" . $order_id);
exit;

?>
