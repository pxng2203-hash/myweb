<?php
session_start();
include 'confing.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_POST['id']) || !isset($_POST['qty'])) {
    die("ข้อมูลไม่ครบ");
}

$id = $_POST['id'];
$qty = intval($_POST['qty']);

$sql = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$product = mysqli_fetch_assoc($sql);

if (!$product) {
    die("ไม่พบสินค้าในระบบ");
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += $qty;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'qty' => $qty
    ];
}

header("Location: cart.php");
exit;
?>
