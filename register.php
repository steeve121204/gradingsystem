<?php
session_start();
include 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $password = $_POST['password'];
    $created_at = date('Y-m-d H:i:s');

    if (empty($role) || empty($username) || empty($email) || empty($contact) || empty($password)) {
        $error = "Please fill in all fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        $check_email = "SELECT * FROM users WHERE email = ? UNION SELECT * FROM admin WHERE email = ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($role == 'admin') {
                $sql = "INSERT INTO admin (adminname, email, contact, password, created_at) VALUES (?, ?, ?, ?, ?)";
            } else {
                $sql = "INSERT INTO users (username, email, contact, password, created_at) VALUES (?, ?, ?, ?, ?)";
            }

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $username, $email, $contact, $hashed_password, $created_at);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Grading System</title>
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
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.8rem;
            font-weight: 600;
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

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
            font-family: inherit;
        }

        input:focus, select:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 45px;
            cursor: pointer;
        }

        .password-container {
            position: relative;
        }

        .password-container input {
            padding-right: 45px;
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
            z-index: 2;
        }

        .toggle-password:hover {
            color: #374151;
            background: #f3f4f6;
        }

        .toggle-password.showing::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 18px;
            height: 2px;
            background: #6b7280;
            transform: translate(-50%, -50%) rotate(45deg);
            border-radius: 1px;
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

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            position: relative;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            background: #ef4444;
            transition: width 0.3s ease, background 0.3s ease;
            border-radius: 2px;
        }

        .password-strength-text {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 4px;
            display: block;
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
            
            input, select {
                padding: 14px 15px;
                font-size: 1rem;
            }
            
            .password-container input {
                padding-right: 45px;
            }
            
            button[type="submit"] {
                padding: 16px;
                font-size: 1.05rem;
            }
            
            .error {
                font-size: 0.9rem;
                padding: 10px;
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
            
            label {
                font-size: 0.9rem;
            }
            
            input, select {
                padding: 12px;
                font-size: 0.95rem;
            }
            
            .password-container input {
                padding-right: 40px;
            }
            
            .toggle-password {
                right: 10px;
                font-size: 1.1rem;
                width: 28px;
                height: 28px;
            }
            
            select {
                padding-right: 40px;
                background-position: right 12px center;
            }
            
            button[type="submit"] {
                padding: 14px;
                font-size: 1rem;
            }
            
            .login-link {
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
            
            .login-link {
                margin-top: 15px;
            }
        }

        /* Accessibility Improvements */
        input:focus-visible,
        select:focus-visible,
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

        /* Form validation styles */
        .form-group.error input,
        .form-group.error select {
            border-color: #dc2626;
        }

        .form-group.error label {
            color: #dc2626;
        }

        .validation-error {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        .form-group.error .validation-error {
            display: block;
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
    <div class="container">
        <div class="header">
            <h2>Create Account</h2>
            <a href="index.php" class="back-home">← Back to Home</a>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="registerForm">
            <div class="form-group">
                <label for="role">Select Role</label>
                <select id="role" name="role" required>
                    <option value="user" selected>User (Student)</option>
                    <option value="admin">Admin (Instructor)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       required 
                       placeholder="Enter your username"
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                       autocomplete="username">
            </div>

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
                <label for="contact">Contact Number</label>
                <input type="tel" 
                       id="contact" 
                       name="contact" 
                       required 
                       placeholder="Enter your contact number"
                       value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>"
                       autocomplete="tel">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Create a password (min. 6 characters)"
                           autocomplete="new-password">
                    <button type="button" class="toggle-password" onclick="togglePassword('password')" aria-label="Show password">
                        <span>👁️‍🗨️</span>
                    </button>
                </div>
                <div class="password-strength">
                    <div class="password-strength-bar" id="passwordStrengthBar"></div>
                </div>
                <span class="password-strength-text" id="passwordStrengthText">Password strength: weak</span>
            </div>

            <button type="submit" id="registerButton">Create Account</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <script>
        // Fixed togglePassword function
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleButton = passwordField.nextElementSibling;
            const icon = toggleButton.querySelector('span');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.textContent = '👁️‍🗨️';
                toggleButton.setAttribute('aria-label', 'Hide password');
                toggleButton.classList.add('showing');
            } else {
                passwordField.type = 'password';
                icon.textContent = '👁️‍🗨️';
                toggleButton.setAttribute('aria-label', 'Show password');
                toggleButton.classList.remove('showing');
            }
            
            // Focus back on the password field after toggle
            passwordField.focus();
        }

        // Add keyboard support for the toggle button
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    const fieldId = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                    togglePassword(fieldId);
                }
            });
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let text = '';

            // Check password strength
            if (password.length >= 6) strength += 25;
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 15;
            if (/[^A-Za-z0-9]/.test(password)) strength += 10;

            // Cap at 100%
            strength = Math.min(strength, 100);

            // Update strength bar
            strengthBar.style.width = strength + '%';

            // Update strength text and color
            if (strength < 30) {
                strengthBar.style.background = '#ef4444';
                text = 'Weak';
            } else if (strength < 60) {
                strengthBar.style.background = '#f59e0b';
                text = 'Fair';
            } else if (strength < 80) {
                strengthBar.style.background = '#10b981';
                text = 'Good';
            } else {
                strengthBar.style.background = '#10b981';
                text = 'Strong';
            }

            strengthText.textContent = `Password strength: ${text}`;
        });

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitButton = document.getElementById('registerButton');
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const inputs = form.querySelectorAll('input[required], select[required]');
                
                inputs.forEach(input => {
                    const formGroup = input.closest('.form-group');
                    formGroup.classList.remove('error');
                    
                    if (!input.value.trim()) {
                        formGroup.classList.add('error');
                        isValid = false;
                    }
                    
                    // Email validation
                    if (input.type === 'email' && input.value) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            formGroup.classList.add('error');
                            isValid = false;
                        }
                    }
                    
                    // Password validation
                    if (input.id === 'password' && input.value.length < 6) {
                        formGroup.classList.add('error');
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
                
                // Show loading state
                submitButton.classList.add('loading');
                submitButton.disabled = true;
                submitButton.innerHTML = '<span style="opacity: 0;">Creating account...</span>';
            });
            
            // Auto-focus on username field
            const usernameField = document.getElementById('username');
            if (usernameField && !usernameField.value) {
                usernameField.focus();
            }
        });
        
        // Handle touch events for mobile
        document.querySelectorAll('input, select, button').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.style.transform = 'scale(0.98)';
            });
            
            element.addEventListener('touchend', function() {
                this.style.transform = '';
            });
        });
        
        // Prevent form submission on enter in non-submit inputs
        document.querySelectorAll('input:not([type="submit"])').forEach(input => {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    // Focus next input
                    const form = this.closest('form');
                    const inputs = Array.from(form.querySelectorAll('input, select, textarea, button'));
                    const index = inputs.indexOf(this);
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
            });
        });
    </script>
</body>
</html>