<?php
include "confing.php";
session_start();

if (!isset($_GET['id'])) {
    die("ไม่พบผู้ใช้");
}

$id = $_GET['id'];

$sql = mysqli_query($conn, "SELECT * FROM user WHERE id = $id");
$user = mysqli_fetch_assoc($sql);

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขผู้ใช้งาน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="homecafe.png">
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
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border: 2px solid #E5D8C6;
}

h3 {
    color: #5C4B3C;
    font-weight: 700;
}

.form-label {
    font-weight: 600;
    color: #5C4B3C;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #CDBBA4;
}

.btn-primary {
    background-color: #C5B39E;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 600;
}

.btn-primary:hover {
    background-color: #B9A995;
}

.btn-secondary {
    background-color: #E5D8C6;
    color: #5C4B3C;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 600;
}

.btn-secondary:hover {
    background-color: #D5C6B4;
}

.profile-img {
    width: 140px; 
    height: 140px; 
    border-radius: 50%; 
    object-fit: cover; 
    border: 4px solid #E5D8C6; 
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
</style>

</head>
<body>

<div class="container mt-5">
    <div class="card card-custom mx-auto" style="max-width: 520px;">

        <h3 class="text-center mb-4">แก้ไขข้อมูลผู้ใช้งาน</h3>

        <form action="" method="POST" enctype="multipart/form-data">

            <div class="text-center mb-3">
                <?php
                $img = (!empty($user['profile']) && file_exists("uploads/" . $user['profile']))
                        ? $user['profile']
                        : "default.png";
                ?>
                <img src="uploads/<?= $img ?>" class="profile-img">
            </div>

            <div class="mb-3">
                <label class="form-label">เปลี่ยนรูปโปรไฟล์</label>
                <input type="file" name="profile" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="fullname" value="<?= $user['fullname'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">ที่อยู่</label>
                <input type="text" name="address" value="<?= $user['address'] ?>" class="form-control">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" name="update" class="btn btn-primary w-50 me-2">บันทึก</button>
                <a href="index2.php" class="btn btn-secondary w-50">กลับหน้าแรก</a>
            </div>

        </form>
    </div>
</div>

<?php
if (isset($_POST['update'])) {

    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $address  = $_POST['address'];

    $filename = $_FILES['profile']['name'];
    $tmp = $_FILES['profile']['tmp_name'];

    if ($filename != "") {

        $newname = time() . "_" . $filename;

        move_uploaded_file($tmp, "uploads/" . $newname);

        $sqlUpdate = "
            UPDATE user SET 
                username = '$username',
                fullname = '$fullname',
                address  = '$address',
                profile  = '$newname'
            WHERE id = $id
        ";

    } else {

        $sqlUpdate = "
            UPDATE user SET 
                username = '$username',
                fullname = '$fullname',
                address  = '$address'
            WHERE id = $id
        ";
    }

    mysqli_query($conn, $sqlUpdate);

    echo "<script>alert('บันทึกสำเร็จ'); window.location='index2.php';</script>";
}
?>

</body>
</html>
