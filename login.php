<?php
session_start();

include 'config.php';

$error = '';
$success = '';
if (isset($_SESSION['logout_toast'])) {
    $logout_toast = $_SESSION['logout_toast'];
    unset($_SESSION['logout_toast']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields!";
    } else {
        $admin_sql = "SELECT * FROM admin WHERE email = ?";
        $stmt = $conn->prepare($admin_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin_result = $stmt->get_result();
        
        if ($admin_result->num_rows == 1) {
            // User is an admin
            $user = $admin_result->fetch_assoc();
            $role = 'admin';
            $username_field = 'adminname';
            $stmt->close();
        } else {
            $stmt->close();
            
            $user_sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $conn->prepare($user_sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $user_result = $stmt->get_result();
            
            if ($user_result->num_rows == 1) {
                // User is a regular user
                $user = $user_result->fetch_assoc();
                $role = 'user';
                $username_field = 'username';
                $stmt->close();
            } else {
                $error = "No account found with that email!";
                $stmt->close();
            }
        }

        if (!empty($user) && isset($user['password'])) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $role;
                $_SESSION['username'] = $user[$username_field];
                
                if ($role == 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: user_dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid password!";
            }
        } elseif (empty($error)) {
            $error = "Invalid login credentials!";
        }
    }
}

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Grading System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 450px;
            position: relative;
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .role-info {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .back-home {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .back-home:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 600;
            font-size: 0.95rem;
        }

        input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
            font-family: inherit;
        }

        input:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            font-size: 1.2rem;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
            width: 30px;
            height: 30px;
            border-radius: 4px;
        }

        .toggle-password:hover {
            color: #374151;
            background: #f3f4f6;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-family: inherit;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .error {
            color: #dc2626;
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            background: #fee2e2;
            border-radius: 8px;
            border: 1px solid #fecaca;
            font-size: 0.95rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success {
            color: #059669;
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            background: #d1fae5;
            border-radius: 8px;
            border: 1px solid #a7f3d0;
            font-size: 0.95rem;
            animation: slideDown 0.3s ease;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .register-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Toast Notification Styles */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            z-index: 1001;
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            max-width: 350px;
        }

        .toast.hiding {
            animation: slideOutRight 0.3s ease-in;
        }

        .toast-icon {
            font-size: 1.2rem;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                display: flex;
                align-items: flex-start;
                min-height: 100vh;
                padding-top: 30px;
            }
            
            .container {
                padding: 25px;
                margin: 0;
                max-width: 100%;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }
            
            h2 {
                font-size: 1.6rem;
            }
            
            .back-home {
                width: 100%;
                text-align: center;
            }
            
            .role-info {
                font-size: 0.9rem;
            }
            
            input {
                padding: 14px 45px 14px 15px;
                font-size: 1rem;
            }
            
            button[type="submit"] {
                padding: 16px;
                font-size: 1.05rem;
            }
            
            .error, .success {
                font-size: 0.9rem;
                padding: 10px;
            }
            
            .toast {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
                text-align: center;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
                padding-top: 20px;
            }
            
            .container {
                padding: 20px;
                border-radius: 10px;
            }
            
            h2 {
                font-size: 1.4rem;
            }
            
            .role-info {
                font-size: 0.85rem;
                margin-bottom: 20px;
            }
            
            label {
                font-size: 0.9rem;
            }
            
            input {
                padding: 12px 40px 12px 12px;
                font-size: 0.95rem;
            }
            
            .toggle-password {
                right: 10px;
                font-size: 1.1rem;
                width: 28px;
                height: 28px;
            }
            
            button[type="submit"] {
                padding: 14px;
                font-size: 1rem;
            }
            
            .register-link {
                font-size: 0.9rem;
            }
            
            .back-home {
                font-size: 0.85rem;
                padding: 8px 12px;
            }
        }

        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 10px;
                align-items: flex-start;
            }
            
            .container {
                padding: 20px;
                margin: 10px 0;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
            
            .role-info {
                margin-bottom: 15px;
            }
            
            .register-link {
                margin-top: 15px;
            }
        }

        /* Accessibility Improvements */
        input:focus-visible,
        button:focus-visible,
        .toggle-password:focus-visible,
        .back-home:focus-visible {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* Loading State */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Print Styles */
        @media print {
            body {
                background: white !important;
            }
            
            .container {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            
            .back-home, button[type="submit"], .toggle-password {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <!-- Toast Notification -->
    <?php if (isset($logout_toast)): ?>
        <div class="toast" id="logoutToast">
            <span class="toast-icon">👋</span>
            <span><?php echo $logout_toast; ?></span>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="header">
            <h2>Login</h2>
            <a href="index.php" class="back-home">← Back to Home</a>
        </div>
        
        <p class="role-info">Sign in to access your grade portal</p>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       required 
                       placeholder="Enter your email"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                       autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Enter your password"
                           autocomplete="current-password">
                    <button type="button" class="toggle-password" onclick="togglePassword('password')" aria-label="Show password">
                        <span>👁️‍🗨️</span>
                    </button>
                </div>
            </div>

            <button type="submit" id="loginButton">Login</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleButton = passwordField.nextElementSibling;
            const icon = toggleButton.querySelector('span');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.textContent = '👁️‍🗨️';
                toggleButton.setAttribute('aria-label', 'Hide password');
            } else {
                passwordField.type = 'password';
                icon.textContent = '👁️‍🗨️';
                toggleButton.setAttribute('aria-label', 'Show password');
            }
            
            passwordField.focus();
        }

        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    const fieldId = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                    togglePassword(fieldId);
                }
            });
        });

        // Auto-hide toast notification
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('logoutToast');
            if (toast) {
                // Auto-hide after 4 seconds
                setTimeout(() => {
                    toast.classList.add('hiding');
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 4000);
                
                // Close toast on click
                toast.addEventListener('click', function() {
                    this.classList.add('hiding');
                    setTimeout(() => {
                        this.remove();
                    }, 300);
                });
            }
            
            // Form submission loading state
            const form = document.getElementById('loginForm');
            const submitButton = document.getElementById('loginButton');
            
            form.addEventListener('submit', function() {
                submitButton.classList.add('loading');
                submitButton.disabled = true;
                submitButton.innerHTML = '<span style="opacity: 0;">Logging in...</span>';
            });
            
            // Auto-focus on email field
            const emailField = document.getElementById('email');
            if (emailField && !emailField.value) {
                emailField.focus();
            }
        });
        
        // Handle touch events for mobile
        document.querySelectorAll('input, button').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.style.transform = 'scale(0.98)';
            });
            
            element.addEventListener('touchend', function() {
                this.style.transform = '';
            });
        });
    </script>
</body>
</html>