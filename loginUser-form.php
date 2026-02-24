<?php
session_start();
include 'confing.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

if (!empty($username) && !empty($password)) {

    $query = mysqli_query($conn, "SELECT * FROM user_ WHERE username='$username'");

    if (mysqli_num_rows($query) === 1) {

        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];

            header("Location: {$base_url}/index3.php");
            exit;
        } else {
            $_SESSION['message'] = 'รหัสผ่านไม่ถูกต้อง!';
        }

    } else {
        $_SESSION['message'] = 'ไม่พบ Username นี้!';
    }

} else {
    $_SESSION['message'] = 'กรุณากรอก Username และ Password!';
}

header("Location: {$base_url}/LoginUser.php");
exit;
?>
