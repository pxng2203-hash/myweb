<?php 
$base_url = 'http://localhost/JP1';

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'jp1';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name) or die('connection failed');

define('PP', 'mylogin2024');
?>
