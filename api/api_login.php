<?php
session_start();
include '../db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(['success' => false, 'message' => 'Both fields are required']);
    exit;
}

// Fetch admin
$stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->execute([$username]);
$admin = $stmt->fetch();

if ($admin && password_verify($password, $admin['password'])) {

    // Generate short-lived session token
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', time() + 120); // 2 minutes from now

    // Store token and expiry in DB
    $pdo->prepare("UPDATE admins SET session_token = ?, session_expiry = ? WHERE id = ?")
        ->execute([$token, $expiry, $admin['id']]);

    // Store minimal info in session
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['session_token'] = $token;
    $_SESSION['session_expiry'] = $expiry;

    // Update last login
    $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);

    echo json_encode(['success' => true, 'message' => 'Login successful', 'session_token' => $token]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}
