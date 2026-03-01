<?php
require_once 'condb.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = json_decode(file_get_contents("php://input"), true);

// GET - ดึงข้อมูลทั้งหมด
if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY emp_id ASC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["success" => true, "data" => $rows]);
    exit();
}

// POST - เพิ่มพนักงาน
if ($method === 'POST') {
    $first_name = $body['first_name'] ?? '';
    $last_name  = $body['last_name']  ?? '';
    $address    = $body['address']    ?? '';
    $phone      = $body['phone']      ?? '';
    $image      = $body['image']      ?? '';

    if (!$first_name || !$last_name) {
        echo json_encode(["success" => false, "message" => "กรุณากรอกชื่อและนามสกุล"]);
        exit();
    }

    $stmt = $pdo->prepare("
        INSERT INTO employees (first_name, last_name, address, phone, image)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$first_name, $last_name, $address, $phone, $image]);
    echo json_encode(["success" => true, "message" => "เพิ่มพนักงานสำเร็จ"]);
    exit();
}

// PUT - แก้ไขพนักงาน
if ($method === 'PUT') {
    $emp_id     = $body['emp_id']     ?? 0;
    $first_name = $body['first_name'] ?? '';
    $last_name  = $body['last_name']  ?? '';
    $address    = $body['address']    ?? '';
    $phone      = $body['phone']      ?? '';
    $image      = $body['image']      ?? '';

    if (!$emp_id) {
        echo json_encode(["success" => false, "message" => "ไม่พบ ID"]);
        exit();
    }

    $stmt = $pdo->prepare("
        UPDATE employees
        SET first_name=?, last_name=?, address=?, phone=?, image=?
        WHERE emp_id=?
    ");
    $stmt->execute([$first_name, $last_name, $address, $phone, $image, $emp_id]);
    echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลสำเร็จ"]);
    exit();
}

// DELETE - ลบพนักงาน
if ($method === 'DELETE') {
    $emp_id = $body['emp_id'] ?? 0;
    if (!$emp_id) {
        echo json_encode(["success" => false, "message" => "ไม่พบ ID"]);
        exit();
    }
    $stmt = $pdo->prepare("DELETE FROM employees WHERE emp_id=?");
    $stmt->execute([$emp_id]);
    echo json_encode(["success" => true, "message" => "ลบพนักงานสำเร็จ"]);
    exit();
}

echo json_encode(["success" => false, "message" => "Method not allowed"]);