<?php
session_start();
include "confing.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $profile_name = "default.png"; 

    if (!empty($_FILES['profile']['name'])) {

        $file_name  = $_FILES['profile']['name'];
        $tmp_name   = $_FILES['profile']['tmp_name'];
        $file_size  = $_FILES['profile']['size'];

        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {

            if ($file_size <= 5 * 1024 * 1024) {

                $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;

                if (move_uploaded_file($tmp_name, "uploads/" . $new_name)) {
                    $profile_name = $new_name;
                }

            } else {
                $_SESSION['message'] = "ไฟล์รูปต้องไม่เกิน 5MB";
                header("Location: register.php");
                exit();
            }

        } else {
            $_SESSION['message'] = "อนุญาตเฉพาะไฟล์ JPG, JPEG, PNG, GIF เท่านั้น";
            header("Location: register.php");
            exit();
        }
    }

    $sql = "
        INSERT INTO user (username, password, fullname, address, profile)
        VALUES ('$username', '$hashed_password', '$fullname', '$address', '$profile_name')
    ";

    if (mysqli_query($conn, $sql)) {

        $_SESSION['message'] = "สมัครสมาชิกสำเร็จ 🎉 กรุณาเข้าสู่ระบบ";
        header("Location: Login.php");
        exit();

    } else {

        $_SESSION['message'] = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
        header("Location: register.php");
        exit();
    }
}
?>
