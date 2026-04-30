<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "devpuls_db"; 

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("<div style='color:white; background:red; padding:10px;'>❌ فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error() . "</div>");
}
?>