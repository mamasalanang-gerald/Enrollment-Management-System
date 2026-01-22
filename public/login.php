<?php
// public/login.php - Login page
require_once __DIR__ . '/../src/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        $result = login($username, $password);
        if ($result['success']) {
            header('Location: index.php');
            exit;
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - Enrollment Management System</title>
    <link rel="stylesheet" href="/DBA/public/assets/style.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body {
            height: 100%;
            overflow: hidden;
        }
        
        body {
            display: flex;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
        }
        
        /* Left Panel - Branding */
        .login-brand {
            flex: 1;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
            height: 100vh;
            animation: slideInLeft 0.6s ease;
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .login-brand::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            top: -150px;
            right: -150px;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(20px); }
        }
        
        .login-brand::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite;
        }
        
        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .brand-logo {
            font-size: 80px;
            margin-bottom: 24px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .brand-title {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }
        
        .brand-subtitle {
            font-size: 16px;
            opacity: 0.9;
            max-width: 340px;
            line-height: 1.7;
            text-align: center;
            font-weight: 300;
        }
        
        .brand-stats {
            display: flex;
            gap: 40px;
            margin-top: 56px;
        }
        
        .brand-stat {
            text-align: center;
        }
        
        .brand-stat-value {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 6px;
        }
        
        .brand-stat-label {
            font-size: 11px;
            opacity: 0.75;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 600;
        }
        
        /* Right Panel - Login Form */
        .login-panel {
            width: 480px;
            min-width: 480px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 50px;
            height: 100vh;
            overflow-y: auto;
            animation: slideInRight 0.6s ease;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .login-header {
            margin-bottom: 32px;
            animation: fadeInUp 0.8s ease 0.1s both;
        }
        
        .login-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #f8fafc;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        
        .login-header p {
            color: #cbd5e1;
            font-size: 15px;
            font-weight: 400;
        }
        
        .login-form {
            background: transparent;
            padding: 0;
            border: none;
            box-shadow: none;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            text-indent: 1px;
        }
        
        .form-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .form-input-icon {
            position: absolute;
            left: 14px;
            color: #64748b;
            font-size: 16px;
            pointer-events: none;
            transition: color 0.3s ease;
        }
        
        .form-group input:focus ~ .form-input-icon,
        .form-group input:not(:placeholder-shown) ~ .form-input-icon {
            color: #3b82f6;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            background: #e2e8f0;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            color: #0f172a;
            font-size: 15px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .form-group input::placeholder {
            color: #64748b;
        }
        
        .form-group input:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #f8fafc;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .password-toggle {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 0;
            font-size: 16px;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .password-toggle:hover {
            color: #cbd5e1;
        }
        
        .login-btn {
            width: 100%;
            padding: 14px 16px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.5);
        }
        
        .login-btn:hover::before {
            left: 100%;
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .login-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .error-alert {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.05));
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            padding: 14px 16px 14px 45px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            animation: slideDown 0.4s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .error-alert::before {
            content: '\f071';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 16px;
            position: absolute;
            left: 14px;
        }
        
        /* Demo Accounts Section */
        .demo-section {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #334155;
            animation: fadeInUp 0.8s ease 0.3s both;
        }
        
        .demo-title {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 14px;
            text-indent: 1px;
        }
        
        .demo-accounts {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .demo-account {
            display: flex;
            align-items: center;
            padding: 12px 14px;
            background: rgba(51, 65, 85, 0.5);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #475569;
        }
        
        .demo-account:hover {
            background: rgba(51, 65, 85, 0.8);
            border-color: #3b82f6;
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        
        .demo-account:active {
            transform: translateX(2px);
        }
        
        .demo-role {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .demo-role-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: white;
            font-weight: 800;
            flex-shrink: 0;
        }
        
        .demo-role-icon.admin { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
        .demo-role-icon.faculty { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .demo-role-icon.student { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
        
        .demo-role-name {
            color: #f8fafc;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.3px;
        }
        
        .demo-creds {
            display: flex;
            gap: 8px;
            color: #94a3b8;
            font-size: 11px;
            font-family: 'Monaco', 'Menlo', monospace;
            font-weight: 600;
        }
        
        .demo-creds span {
            background: rgba(15, 23, 42, 0.6);
            padding: 4px 8px;
            border-radius: 5px;
            border: 1px solid #334155;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .login-brand {
                display: none;
            }
            
            .login-panel {
                width: 100%;
                min-width: 100%;
                padding: 40px 32px;
            }
        }
        
        @media (max-width: 600px) {
            .login-panel {
                padding: 32px 24px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
            
            .demo-account {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .demo-creds {
                margin-left: 42px;
            }
            
            .form-group input {
                padding: 12px 14px 12px 40px;
            }
        }
    </style>
</head>
<body>
    <!-- Left Branding Panel -->
    <div class="login-brand">
        <div class="brand-content">
            <div class="brand-logo"><i class="fas fa-graduation-cap"></i></div>
            <h1 class="brand-title">Enrollment Management System</h1>
            <p class="brand-subtitle">Streamline your academic management with our enrollment system</p>
        </div>
    </div>
    
    <!-- Right Login Panel -->
    <div class="login-panel">
        <div class="login-header">
            <h1>Welcome back</h1>
            <p>Sign in to access your dashboard</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-alert"><?= h($error) ?></div>
        <?php endif; ?>
        
        <form class="login-form" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="form-input-wrapper">
                    <input type="text" id="username" name="username" placeholder="Enter your username" value="<?= h($_POST['username'] ?? '') ?>" required autofocus>
                    <i class="fas fa-user form-input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="form-input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <i class="fas fa-lock form-input-icon"></i>
                    <button type="button" class="password-toggle" id="togglePassword" title="Show/hide password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="login-btn">Sign In</button>
        </form>
        
        <div class="demo-section">
            <div class="demo-title">Quick Access - Demo Accounts</div>
            <div class="demo-accounts">
                <div class="demo-account" onclick="fillCredentials('admin', 'admin123')">
                    <div class="demo-role">
                        <div class="demo-role-icon admin">A</div>
                        <span class="demo-role-name">Super Admin</span>
                    </div>
                    <div class="demo-creds">
                        <span>admin</span>
                        <span>admin123</span>
                    </div>
                </div>
                
                <div class="demo-account" onclick="fillCredentials('faculty', 'faculty123')">
                    <div class="demo-role">
                        <div class="demo-role-icon faculty">F</div>
                        <span class="demo-role-name">Faculty</span>
                    </div>
                    <div class="demo-creds">
                        <span>faculty</span>
                        <span>faculty123</span>
                    </div>
                </div>
                
                <div class="demo-account" onclick="fillCredentials('student', 'student123')">
                    <div class="demo-role">
                        <div class="demo-role-icon student">S</div>
                        <span class="demo-role-name">Student</span>
                    </div>
                    <div class="demo-creds">
                        <span>student</span>
                        <span>student123</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Password visibility toggle
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Update icon
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }
        
        // Fill credentials for demo accounts
        function fillCredentials(username, password) {
            document.getElementById('username').value = username;
            document.getElementById('password').value = password;
            
            // Reset password input type to password
            const passwordInput = document.getElementById('password');
            if (passwordInput.getAttribute('type') === 'text') {
                passwordInput.setAttribute('type', 'password');
                const icon = document.querySelector('.password-toggle i');
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
            
            document.getElementById('username').focus();
        }
        
        // Add loading state to submit button
        const loginForm = document.querySelector('.login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                const btn = this.querySelector('.login-btn');
                btn.disabled = true;
                btn.textContent = 'Signing in...';
            });
        }
    </script>
</body>
</html>
