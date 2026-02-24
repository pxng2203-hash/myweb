<?php
session_start();
include 'confing.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

if(!empty($username) && !empty($password)) {
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='{$username}'");
    $row = mysqli_num_rows($query);

    if($row === 1) {
        $user = mysqli_fetch_assoc($query);
    if (password_verify($password, $user['password'])) {

        $_SESSION[PP . 'checklogin'] = true;
        $_SESSION[PP . 'id'] = $user['id'];
        $_SESSION[PP . 'fullname'] = $user['fullname'];

        header("location:{$base_url}/index2.php");
    } 
    else {
        $_SESSION['message'] = 'Username or Password is invalid!';
        header("location: {$base_url}/Login.php");
                }

    } 
    else {
        $_SESSION['message'] = 'Username not found!';
        header("location: {$base_url}/Login.php");
    }

} 
else {
     $_SESSION['message'] = 'Username or Password is required!';
     header("location: {$base_url}/Login.php");
}