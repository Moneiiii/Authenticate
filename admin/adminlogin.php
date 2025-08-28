<?php
session_start();
include '../db.php';
// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) { 
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
}

// Set session expiration time (2 minutes = 120 seconds)
$session_lifetime = 120; // seconds
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} elseif (time() - $_SESSION['created'] > $session_lifetime) {
    // Session expired, destroy it
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['created'] = time();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login </title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f0f4f8 0%, #d9e6f2 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-container {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    padding: 40px;
}

.login-header h1 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 20px;
    color: #1e88e5;
}

.login-body .form-group {
    margin-bottom: 20px;
    position: relative;
}

input[type="text"], input[type="password"] {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
    box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

input[type="text"]:focus, input[type="password"]:focus {
    border-color: #1e88e5;
    box-shadow: 0 0 0 3px rgba(30,136,229,0.1);
    outline: none;
}

.btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 500;
    font-size: 16px;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(to right, #42a5f5, #1e88e5);
    color: #fff;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(30,136,229,0.3);
}

.btn-register {
    background: #f1f5f9;
    color: #1e88e5;
    border: 1px solid #cfd8dc;
    margin-top: 10px;
    text-align: center;
    display: block;
    padding: 12px;
    border-radius: 10px;
    text-decoration: none;
}

.btn-register:hover {
    background: #e3f2fd;
}

.alert {
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    margin-bottom: 15px;
}

.error { background: #fdecea; color: #d93025; }
.success { background: #e6f4ea; color: #188038; }

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 14px;
    color: #1e88e5;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}
</style>
</head>
<body>
<div class="login-container">
    <div class="login-header">
        <h1>Sign In</h1>
    </div>
    <div class="login-body">
        <div id="message"></div>
        <form id="loginForm">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <span class="password-toggle" id="togglePassword">Show</span>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
            <a href="adminregister.php" class="btn-register">Register</a>
        </form>
    </div>
</div>

<script>
// Password toggle
document.getElementById('togglePassword').addEventListener('click', function(){
    const pass = document.getElementById('password');
    if(pass.type === "password") {
        pass.type = "text";
        this.textContent = "Hide";
    } else {
        pass.type = "password";
        this.textContent = "Show";
    }
});

// AJAX login
document.getElementById('loginForm').addEventListener('submit', function(e){
    e.preventDefault();
    const username = this.username.value.trim();
    const password = this.password.value;
    const csrf_token = this.csrf_token.value;

    fetch('../api/api_login.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username, password, csrf_token}),
        credentials: 'include'
    })
    .then(res => res.json())
    .then(data => {
        const msgDiv = document.getElementById('message');
        msgDiv.innerHTML = `<div class="alert ${data.success ? 'success' : 'error'}">${data.message}</div>`;
        if(data.success){
            setTimeout(() => window.location.href = 'dashboard.php', 1000);
        }
    })
    .catch(err => {
        const msgDiv = document.getElementById('message');
        msgDiv.innerHTML = `<div class="alert error">Something went wrong. Try again.</div>`;
    });
});
</script>
</body>
</html>
