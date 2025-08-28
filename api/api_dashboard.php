<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['admin_id'])){
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
    exit;
}

// Example DB connection
$conn = new mysqli("localhost", "db_user", "db_pass", "db_name");
if($conn->connect_error){
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

$admin_id = $_SESSION['admin_id'];

// Fetch admin info
$sqlAdmin = "SELECT username,email,joined FROM admins WHERE id=?";
$stmt = $conn->prepare($sqlAdmin);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(["success"=>false,"message"=>"Admin not found"]);
    exit;
}

$admin = $result->fetch_assoc();

// Fetch recent actions
$sqlActions = "SELECT action,date FROM actions WHERE admin_id=? ORDER BY date DESC LIMIT 5";
$stmt = $conn->prepare($sqlActions);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$actionsResult = $stmt->get_result();

$recentActions = [];
while($row = $actionsResult->fetch_assoc()){
    $recentActions[] = $row;
}

// Return JSON
echo json_encode([
    "success" => true,
    "admin" => $admin,
    "recentActions" => $recentActions
]);
?>
