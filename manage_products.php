<?php
session_start();
include 'confing.php';

if (isset($_GET['delete_id'])) {

    $id = filter_var($_GET['delete_id'], FILTER_VALIDATE_INT);

    if ($id === false) {
        $_SESSION['message'] = "ID ไม่ถูกต้อง!";
        header("Location: manage_products.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imagePath = $row['image'];
        
        if (!empty($imagePath) && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $delete_stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        $delete_stmt->execute();

        if ($delete_stmt->affected_rows > 0) {
            $_SESSION['message'] = "ลบสินค้าสำเร็จ!";
        } else {
            $_SESSION['message'] = "ไม่พบสินค้านี้!";
        }

    } else {
        $_SESSION['message'] = "ไม่พบสินค้านี้!";
    }

    header("Location: manage_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสินค้า | Coffee Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="homecafe.png">
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f9f5f0; color:#4b3f32; }
        body::before {
            content: ""; position: fixed; top:0; left:0; width:100%; height:100%;
            background-image: url('cafe.jpeg'); background-size: cover; background-position:center;
            opacity:0.05; z-index:-1;
        }
        .container { margin-top:80px; }
        h1 { text-align:center; margin-bottom:40px; color:#3e2f24; font-weight:600; }
        .menu-card { border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); padding:20px; transition:0.3s; background-color:#fff8f0; }
        .menu-card:hover { transform: translateY(-5px); }
        .menu-card img { border-radius:15px; width:100%; height:200px; object-fit:cover; }
        .menu-card h5 { margin-top:15px; font-weight:600; }
        .menu-card p { color:#5c4b3c; }
        .btn-primary, .btn-danger { border-radius:12px; padding:8px 16px; transition:0.3s; }
        .btn-primary:hover, .btn-danger:hover { transform: translateY(-2px); }
        .alert { border-radius:12px; font-size:0.95rem; }
        .action-buttons { margin-top:10px; }
    </style>
</head>
<body>
<div class="container">

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <h1>จัดการสินค้า</h1>
    <div class="text-center mb-4">
        <a href="add_product.php" class="btn btn-primary">เพิ่มสินค้าใหม่</a>
        <a href="index2.php" class="btn btn-primary">กลับหน้าแรก</a>
    </div>

    <div class="row g-4">
        <?php
        $products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
        if ($products->num_rows > 0) {
            while ($row = $products->fetch_assoc()) {
        ?>
            <div class="col-md-4">
                <div class="menu-card">
                    <img src="<?php echo htmlspecialchars($row['image']) ?: 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                    <p><strong><?php echo number_format((float)$row['price'], 2); ?> บาท</strong></p>
                    <div class="action-buttons d-flex justify-content-between">
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-48">แก้ไข</a>
                        <a href="manage_products.php?delete_id=<?php echo $row['id']; ?>"
                           class="btn btn-danger w-48"
                           onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?')">ลบ</a>
                    </div>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-center'>ยังไม่มีสินค้าในระบบ</p>";
        }
        ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
