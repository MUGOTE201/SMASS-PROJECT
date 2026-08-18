<?php
session_start();
include 'config/database.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['farmer_id'] = $user['farmer_id'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartAgri IoT - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f0;
            min-height: 100vh;
            display: flex;
            overflow-y: auto;
        }
        
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #0a1f14 0%, #1b4332 40%, #2d6a4f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }
        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(82, 183, 136, 0.1) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.5); }
        }
        
        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            padding: 40px;
            max-width: 420px;
        }
        
        .brand-logo {
            width: 75px;
            height: 75px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .brand-logo i {
            font-size: 2.2rem;
            color: #52b788;
        }
        
        .brand-content h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }
        
        .brand-content p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
            margin-bottom: 30px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
        }
        
        .feature-item i {
            font-size: 1.1rem;
            color: #52b788;
            width: 22px;
            text-align: center;
        }
        
        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            min-height: 100vh;
            padding: 30px;
        }
        
        .login-form-container {
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            margin-bottom: 30px;
        }
        
        .login-header h2 {
            font-size: 1.7rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 5px;
        }
        
        .login-header p {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            z-index: 1;
            pointer-events: none;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 40px 12px 40px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: #fafbfc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #52b788;
            background: white;
            box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.1);
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 1.1rem;
            background: none;
            border: none;
            padding: 5px;
            z-index: 1;
        }
        
        .toggle-password:hover {
            color: #52b788;
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: #6b7280;
            cursor: pointer;
        }
        
        .remember-me input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #52b788;
            cursor: pointer;
        }
        
        .forgot-password {
            font-size: 0.82rem;
            color: #52b788;
            text-decoration: none;
            font-weight: 500;
        }
        
        .forgot-password:hover {
            color: #2d6a4f;
            text-decoration: underline;
        }
        
        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2d6a4f, #40916c);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, #1b4332, #2d6a4f);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 106, 79, 0.3);
        }
        
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error i {
            font-size: 1.1rem;
        }
        
        .demo-section {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .demo-section h6 {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ca3af;
            margin-bottom: 10px;
        }
        
        .demo-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin: 2px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid;
            background: white;
        }
        
        .demo-badge:hover {
            transform: translateY(-2px);
        }
        
        .demo-admin { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
        .demo-farmer { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
        .demo-agronomist { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
        .demo-viewer { background: #f9fafb; color: #6b7280; border-color: #e5e7eb; }
        
        .footer-text {
            text-align: center;
            margin-top: 25px;
            font-size: 0.75rem;
            color: #9ca3af;
        }
        
        @media (max-width: 768px) {
            .login-left {
                display: none;
            }
            .login-right {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Left Panel -->
    <div class="login-left">
        <div class="brand-content">
            <div class="brand-logo">
                <i class="bi bi-robot"></i>
            </div>
            <h1>SmartAgri IoT</h1>
            <p>Intelligent agriculture monitoring and management for modern farming</p>
            
            <div class="feature-item">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Real-time sensor monitoring</span>
            </div>
            <div class="feature-item">
                <i class="bi bi-droplet"></i>
                <span>Automated irrigation control</span>
            </div>
            <div class="feature-item">
                <i class="bi bi-cloud-sun"></i>
                <span>Weather & soil analytics</span>
            </div>
            <div class="feature-item">
                <i class="bi bi-bell"></i>
                <span>Smart alerts & recommendations</span>
            </div>
        </div>
    </div>
    
    <!-- Right Panel -->
    <div class="login-right">
        <div class="login-form-container">
            <div class="login-header">
                <h2>Welcome back</h2>
                <p>Sign in to your account to continue</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Enter your username" value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" onclick="togglePass()">
                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" checked>
                        Remember me
                    </label>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                
                <button type="submit" name="login" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In
                </button>
            </form>
            
            <div class="demo-section">
                <h6>Demo Accounts (password: 123456)</h6>
                <div>
                    <span class="demo-badge demo-admin" onclick="fillLogin('admin')">Admin</span>
                    <span class="demo-badge demo-farmer" onclick="fillLogin('farmer1')">Farmer</span>
                    <span class="demo-badge demo-agronomist" onclick="fillLogin('agronomist1')">Agronomist</span>
                    <span class="demo-badge demo-viewer" onclick="fillLogin('viewer1')">Viewer</span>
                </div>
            </div>
            
            <div class="footer-text">
                &copy; <?php echo date('Y'); ?> SmartAgri IoT. All rights reserved.
            </div>
        </div>
    </div>
    
    <script>
        function togglePass() {
            var passInput = document.getElementById('password');
            var toggleIcon = document.getElementById('toggleIcon');
            
            if (passInput.type === 'password') {
                passInput.type = 'text';
                toggleIcon.className = 'bi bi-eye';
            } else {
                passInput.type = 'password';
                toggleIcon.className = 'bi bi-eye-slash';
            }
        }
        
        function fillLogin(username) {
            document.querySelector('input[name="username"]').value = username;
            document.querySelector('input[name="password"]').value = '123456';
        }
    </script>
</body>
</html>