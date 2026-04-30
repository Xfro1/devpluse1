<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
    exit();
}

// 1. تحديث الاسم والصورة في السيشين (حتى تتحدث الواجهة فوراً)
if (isset($data['name'])) {
    $_SESSION['user_name'] = $data['name'];
}

if (isset($data['img']) && !empty($data['img'])) {
    $_SESSION['user_image'] = $data['img'];
}

// هنا ممكن تضيفين كود SQL لتحديث قاعدة البيانات إذا ردتي الحفظ دائمي
/*
include 'db.php';
$user_id = $_SESSION['user_id'];
$name = mysqli_real_escape_string($conn, $data['name']);
mysqli_query($conn, "UPDATE users SET full_name = '$name' WHERE id = '$user_id'");
*/

echo json_encode(['status' => 'success']);
?>