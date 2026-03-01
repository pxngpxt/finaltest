<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_FILES['image'])) {
    echo json_encode(["success" => false, "message" => "ไม่พบไฟล์"]);
    exit();
}

$file    = $_FILES['image'];
$ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif','webp'];

if (!in_array($ext, $allowed)) {
    echo json_encode(["success" => false, "message" => "อนุญาตเฉพาะไฟล์รูปภาพ"]);
    exit();
}

$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$filename = uniqid('emp_') . '.' . $ext;
if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
    echo json_encode(["success" => true, "filename" => "uploads/" . $filename]);
} else {
    echo json_encode(["success" => false, "message" => "อัปโหลดไม่สำเร็จ"]);
}