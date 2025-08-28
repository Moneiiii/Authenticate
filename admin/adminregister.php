<?php
session_start();
include '../db.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration </title>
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

.register-container {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 420px;
    padding: 40px;
}

.register-header h1 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 20px;
    color: #1e88e5;
}

.register-body .form-group {
    margin-bottom: 20px;
    position: relative;
}

input[type="text"], input[type="password"], input[type="email"] {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 15px;
    box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

input:focus {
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

.alert {
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    margin-bottom: 15px;
}

.error { background: #fdecea; color: #d93025; }
.success { background: #e6f4ea; color: #188038; }
</style>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <h1> Registration</h1>
    </div>
    <div class="register-body">
        <div id="message"></div>
        <form id="registerForm">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
            
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        <a href="adminlogin.php" style="display:block; text-align:center; margin-top:15px; color:#1e88e5;">Already have an account? Login</a>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e){
    e.preventDefault();
    
    const formData = {
        username: this.username.value.trim(),
        email: this.email.value.trim(),
        password: this.password.value,
        confirm_password: this.confirm_password.value,
        csrf_token: this.csrf_token.value
    };

    fetch('../api/api_register.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData),
        credentials: 'include'
    })
    .then(res => res.json())
    .then(data => {
        const msgDiv = document.getElementById('message');
        msgDiv.innerHTML = `<div class="alert ${data.success ? 'success' : 'error'}">${data.message}</div>`;
        if(data.success){
            setTimeout(() => window.location.href = 'adminlogin.php', 1500);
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
