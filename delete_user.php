<?php
include "confing.php";
session_start();

if (!isset($_GET['id'])) {
    die("ไม่พบผู้ใช้");
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE id = $id");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}

if (isset($_POST['confirm_delete'])) {

    if (!empty($user['profile']) && $user['profile'] != "default.png") {
        if (file_exists("uploads/" . $user['profile'])) {
            unlink("uploads/" . $user['profile']);
        }
    }

    mysqli_query($conn, "DELETE FROM user WHERE id = $id");

    echo "<script>alert('ลบผู้ใช้เรียบร้อยแล้ว'); window.location='index2.php';</script>";
    exit;
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลบผู้ใช้งาน</title>
    <link rel="icon" type="image/png" href="homecafe.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet" />

<style>
body {
    font-family: 'Prompt', sans-serif;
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

.card-custom {
    background: #F9F7F2;
    border-radius: 22px;
    padding: 30px;
    max-width: 500px;
    margin: auto;
    margin-top: 70px;
    border: 2px solid #E5D8C6;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.profile-img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #E5D8C6;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.btn-danger {
    background-color: #FF6B6B;
    border: none;
    padding: 10px 22px;
    border-radius: 14px;
    font-weight: 600;
}

.btn-danger:hover {
    background-color: #ff4d4d;
}

.btn-secondary {
    background-color: #E5D8C6;
    color: #5C4B3C;
    border: none;
    padding: 10px 20px;
    border-radius: 14px;
    font-weight: 600;
}

.btn-secondary:hover {
    background-color: #D5C6B4;
}
</style>

</head>

<body>

<div class="card-custom">

    <h3 class="text-center mb-3">ลบผู้ใช้งาน</h3>

    <div class="text-center mb-3">
        <?php
        $img = (!empty($user['profile']) && file_exists("uploads/" . $user['profile']))
                ? $user['profile']
                : "default.png";
        ?>
        <img src="uploads/<?= $img ?>" class="profile-img">
    </div>

    <h5 class="text-center mb-2">@<?= $user['username'] ?></h5>
    <p class="text-center text-danger"><b>คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้?</b></p>

    <form action="" method="POST" class="text-center mt-4">

        <button type="submit" name="confirm_delete" class="btn btn-danger w-50 mb-3">
            ✔ ยืนยันการลบ
        </button>

        <a href="index2.php" class="btn btn-secondary w-50">
            ✖ ยกเลิก
        </a>

    </form>

</div>

</body>
</html>
