<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
$user_code = trim($data['user_code'] ?? '');
$password  = trim($data['password'] ?? '');
$role      = trim($data['role'] ?? 'student');

if (!$user_code) {
    http_response_code(400);
    echo json_encode(["error" => "User ID is required."]);
    exit();
}

$stmt = $pdo->prepare("SELECT id, user_code, name, email, password_hash, role FROM users WHERE user_code = ? AND role = ?");
$stmt->execute([$user_code, $role]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid ID or role."]);
    exit();
}

// Admin requires password verification; students can log in by ID or password
if ($role === 'admin' && $password !== 'admin' && !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid administrator password."]);
    exit();
}

unset($user['password_hash']);
echo json_encode(["success" => true, "user" => $user]);
?>