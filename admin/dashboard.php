<?php
session_start();
include '../db.php';

// Check if session token exists
if (!isset($_SESSION['admin_id'], $_SESSION['session_token'])) {
    header('Location: adminlogin.php');
    exit;
}

// Fetch token info from DB
$stmt = $pdo->prepare("SELECT session_token, session_expiry, username, email, created_at FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

if (!$admin) {
    // Invalid admin
    session_unset();
    session_destroy();
    header('Location: adminlogin.php');
    exit;
}

// Validate token and expiry
$current_time = new DateTime();
$expiry_time = new DateTime($admin['session_expiry'] ?? '1970-01-01 00:00:00');

if ($_SESSION['session_token'] !== $admin['session_token'] || $current_time > $expiry_time) {
    // Token invalid or expired
    session_unset();
    session_destroy();
    echo "<script>alert('Session expired. Please login again.'); window.location.href='adminlogin.php';</script>";
    exit;
}

// Token is valid, user can access dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | AI-Solutions</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f4f8; margin:0; }
.dashboard-container { max-width:1000px; margin:50px auto; padding:30px; background:#fff; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.05);}
h1,h2,h3 { color:#333; }
.recent-actions table { width:100%; border-collapse:collapse; }
.recent-actions th, .recent-actions td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
.recent-actions th { background:#f6f9fc; }
.logout-btn { display:inline-block; padding:10px 20px; background:#e53e3e; color:#fff; border-radius:6px; text-decoration:none; font-weight:500; }
.logout-btn:hover { background:#c53030; }
</style>
</head>
<body>
<div class="dashboard-container">
    <h1>Dashboard</h1>
    
    <div class="admin-info">
        <h2>Welcome, <span id="adminUsername"><?= htmlspecialchars($admin['username']) ?></span></h2>
        <p>Email: <span id="adminEmail"><?= htmlspecialchars($admin['email']) ?></span></p>
        <p>Joined: <span id="adminJoined"><?= htmlspecialchars($admin['created_at']) ?></span></p>
    </div>

    <div class="recent-actions">
        <h3>Recent Actions</h3>
        <table>
            <thead>
                <tr><th>Action</th><th>Date</th></tr>
            </thead>
            <tbody id="actionsBody">
                <tr><td colspan="2">Loading...</td></tr>
            </tbody>
        </table>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<script>
async function loadDashboard() {
    try {
        const res = await fetch('api/api_dashboard.php', {
            credentials: 'include'
        });
        const data = await res.json();

        if(data.success){
            const tbody = document.getElementById('actionsBody');
            tbody.innerHTML = '';
            if(data.recentActions.length){
                data.recentActions.forEach(action => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${action.action}</td><td>${action.date}</td>`;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="2">No recent actions found.</td></tr>';
            }
        } else {
            alert(data.message);
            window.location.href='adminlogin.php';
        }
    } catch(err){
        console.error(err);
        document.getElementById('actionsBody').innerHTML = '<tr><td colspan="2">Error loading data.</td></tr>';
    }
}

// Auto-logout after session expiry
const sessionExpiry = new Date('<?= $admin['session_expiry'] ?>').getTime();
const now = new Date().getTime();
const timeout = sessionExpiry - now;

if(timeout > 0){
    setTimeout(() => {
        alert('Session expired. Please login again.');
        window.location.href='adminlogin.php';
    }, timeout);
}

loadDashboard();
</script>
</body>
</html>
