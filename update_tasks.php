<?php
session_start();
$host = "localhost"; $user = "root"; $pass = ""; $dbname = "devpuls_db"; 
$conn = mysqli_connect($host, $user, $pass, $dbname);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    
    if (isset($_POST['update_focus'])) {
        $task_name = mysqli_real_escape_string($conn, $_POST['task_name']);
        mysqli_query($conn, "INSERT INTO activities (user_id, action, detail, time) VALUES ('$user_id', 'Focus Started', '$task_name', NOW())");
        echo "success";
    }
}
?>