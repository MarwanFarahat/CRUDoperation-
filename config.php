<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_db";

// إنشاء الاتصال
$conn = mysqli_connect($servername, $username, $password, $dbname);

// التحقق من الاتصال
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
