<?php
session_start();
include 'confing.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    $_SESSION['message'] = "ไม่พบสินค้าที่ต้องการแก้ไข!";
    header("Location: manage_products.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0){
    $_SESSION['message'] = "ไม่พบสินค้านี้!";
    header("Location: manage_products.php");
    exit;
}

$product = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']); 
    $image = $product['image']; 

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "uploads/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $image = $target_dir . time() . "_" . basename($_FILES['image']['name']);

        if($_FILES['image']['error'] === 0){
            if(move_uploaded_file($_FILES['image']['tmp_name'], $image)){

                if(file_exists($product['image'])){
                    unlink($product['image']);
                }
            } else {
                $_SESSION['message'] = "อัปโหลดรูปภาพไม่สำเร็จ!";
                header("Location: edit_product.php?id=$id");
                exit;
            }
        } else {
            $_SESSION['message'] = "เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ! รหัส: ".$_FILES['image']['error'];
            header("Location: edit_product.php?id=$id");
            exit;
        }
    }

    $stmt_update = mysqli_prepare($conn, "UPDATE products SET name=?, description=?, price=?, image=?, category=? WHERE id=?");
    mysqli_stmt_bind_param($stmt_update, "ssdssi", $name, $description, $price, $image, $category, $id);

    if(mysqli_stmt_execute($stmt_update)){
        $_SESSION['message'] = "แก้ไขสินค้าสำเร็จ!";
        header("Location: manage_products.php");
        exit;
    } else {
        $_SESSION['message'] = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
        header("Location: edit_product.php?id=$id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า | Coffee Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="homecafe.png">
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f9f5f0; color: #4b3f32; }
        body::before {
            content:""; position:fixed; top:0; left:0; width:100%; height:100%;
            background-image:url('cafe.jpeg'); background-size:cover; background-position:center; opacity:0.08; z-index:-1;
        }
        .container { background-color:#fff; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); padding:50px; margin-top:80px; max-width:600px; }
        h1 { text-align:center; color:#3e2f24; margin-bottom:30px; font-weight:600; }
        .form-label { font-weight:500; color:#5c4b3c; }
        .form-control { border-radius:10px; border:1px solid #cbbba0; background-color:#fdfaf6; transition:0.3s; }
        .form-control:focus { box-shadow:0 0 8px rgba(168,124,85,0.4); border-color:#a87c55; }
        .btn-primary { background-color:#a87c55; border:none; border-radius:12px; padding:10px 20px; transition:0.3s; }
        .btn-primary:hover { background-color:#8b6547; transform: translateY(-2px); }
        .alert { border-radius:12px; font-size:0.95rem; }
        #preview { display:block; margin:15px auto; max-width:200px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <?php if(!empty($_SESSION['message'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <h1>แก้ไขสินค้า</h1>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">หมวดหมู่</label>
            <select class="form-select" name="category" required>
                <option value="food" <?php if($product['category']=='food') echo 'selected'; ?>>อาหาร</option>
                <option value="drink" <?php if($product['category']=='drink') echo 'selected'; ?>>เครื่องดื่ม</option>
                <option value="cake" <?php if($product['category']=='cake') echo 'selected'; ?>>เค้ก</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">ชื่อสินค้า</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">รายละเอียดสินค้า</label>
            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">ราคา</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">รูปภาพสินค้า</label>
            <input type="file" name="image" class="form-control" id="imageInput">
            <img id="preview" src="<?php echo $product['image'] ?: 'default.jpg'; ?>" alt="Preview">
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">แก้ไขสินค้า</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('preview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>
