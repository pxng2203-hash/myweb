<?php
session_start();
include "confing.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $profile_name = "default.png";

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (!empty($_FILES['profile']['name'])) {

        $file_name = $_FILES['profile']['name'];
        $tmp_name  = $_FILES['profile']['tmp_name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($ext, $allowed)) {
            $_SESSION['message'] = "ไฟล์รูปไม่ถูกต้อง";
            header("Location: registerUser.php");
            exit();
        }

        $new_name = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($tmp_name, "uploads/" . $new_name);
        $profile_name = $new_name;
    }

    $sql = "
        INSERT INTO user_ (username,password,fullname,address,profile)
        VALUES ('$username','$hashed_password','$fullname','$address','$profile_name')
    ";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "สมัครสมาชิกสำเร็จ 🎉 กรุณาเข้าสู่ระบบ";
        header("Location: LoginUser.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
        header("Location: registerUser.php");
        exit();
    }
}
?>
