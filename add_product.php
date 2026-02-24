<?php
session_start();
include 'confing.php';

if(isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $image = null;
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {

        $target_dir = "uploads/";

        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $image = $target_dir . time() . "_" . basename($_FILES['image']['name']);

        if($_FILES['image']['error'] !== 0){
            $_SESSION['message'] = "เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ!";
            header("Location: add_product.php");
            exit;
        }

        if(!move_uploaded_file($_FILES['image']['tmp_name'], $image)){
            $_SESSION['message'] = "อัปโหลดรูปภาพล้มเหลว!";
            header("Location: add_product.php");
            exit;
        }
    }

    $sql = "INSERT INTO products (name, description, price, image, category)
            VALUES ('$name', '$description', '$price', '$image', '$category')";

    if(mysqli_query($conn, $sql)){
        $_SESSION['message'] = "เพิ่มสินค้าสำเร็จ!";
        header("Location: index2.php");
        exit;
    } else {
        $_SESSION['message'] = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
        header("Location: add_product.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เพิ่มสินค้า | Coffee Cafe</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="homecafe.png">

<style>
    body {
        font-family: 'Prompt', sans-serif;
        background-color: #f3eee7;
        color: #4a3d33;
        margin: 0;
        padding: 0;
    }

    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image: url('cafe.jpeg');
        background-size: cover;
        background-position: center;
        opacity: 0.12;
        z-index: -1;
    }

    .container-box {
        width: 90%;
        max-width: 650px;
        background: #fffdf9;
        padding: 35px;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        margin: 50px auto;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { transform: translateY(10px); opacity: 0; }
        to   { transform: translateY(0); opacity: 1; }
    }

    h1 {
        text-align: center;
        color: #3c2f25;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
        margin-bottom: 6px;
        color: #5a4a3f;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #d0c3b8;
        background: #f8f5f2;
        transition: 0.25s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #b8957a;
        box-shadow: 0 0 8px rgba(184, 149, 122, 0.3);
    }

    .btn-main {
        background: #b48762;
        border: none;
        padding: 10px;
        border-radius: 15px;
        font-weight: 600;
        color: white;
        transition: 0.2s;
    }

    .btn-main:hover {
        background: #9c7253;
        transform: translateY(-2px);
    }

    .btn-secondary-custom {
        background: #7a6654;
        border: none;
        padding: 10px;
        border-radius: 15px;
        color: white;
        margin-top: 10px;
    }

    #preview {
        width: 180px;
        display: none;
        margin: 15px auto;
        border-radius: 16px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

</style>
</head>

<body>

<div class="container-box">
    
    <?php if(!empty($_SESSION['message'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h1>เพิ่มสินค้าใหม่</h1>

    <form method="post" enctype="multipart/form-data">

        <label class="form-label">หมวดหมู่สินค้า</label>
        <select class="form-select mb-3" name="category" required>
            <option value="food">🍽️ อาหาร</option>
            <option value="drink">🥤 เครื่องดื่ม</option>
            <option value="cake">🍰 เค้ก</option>
        </select>

        <label class="form-label">ชื่อสินค้า</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label class="form-label">รายละเอียดสินค้า</label>
        <textarea name="description" rows="3" class="form-control mb-3"></textarea>

        <label class="form-label">ราคา (บาท)</label>
        <input type="number" name="price" class="form-control mb-3" required>

        <label class="form-label">รูปสินค้า</label>
        <input type="file" name="image" class="form-control" id="imageInput">

        <img id="preview" src="#">

        <button type="submit" name="submit" class="btn-main w-100 mt-3">เพิ่มสินค้า</button>

        <a href="manage_products.php" class="btn-secondary-custom w-100 d-block text-center">จัดการสินค้า</a>
        <a href="index2.php" class="btn-secondary-custom w-100 d-block text-center">กลับหน้าแรก</a>

    </form>
</div>

<script>
const imageInput = document.getElementById("imageInput");
const preview = document.getElementById("preview");

imageInput.addEventListener("change", function() {
    const file = this.files[0];
    if (file) {
        preview.style.display = "block";
        const reader = new FileReader();
        reader.onload = e => preview.src = e.target.result;
        reader.readAsDataURL(file);
    } else {
        preview.style.display = "none";
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
