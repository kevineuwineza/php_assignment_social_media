<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'instagram_clone';
$username = 'root';
$password = '';

// Create connection
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = trim($_POST['contact'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $fullname = trim($_POST['fullname'] ?? '');
    $user = trim($_POST['username'] ?? '');
    $confirm_pwd = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($contact)) {
        $errors[] = "Mobile Number or Email is required";
    } elseif (!filter_var($contact, FILTER_VALIDATE_EMAIL) && !preg_match('/^[0-9]{10}$/', $contact)) {
        $errors[] = "Please enter a valid email or 10-digit mobile number";
    }
    
    if (empty($pwd)) {
        $errors[] = "Password is required";
    } elseif (strlen($pwd) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    if (empty($confirm_pwd)) {
        $errors[] = "Please confirm your password";
    } elseif ($pwd !== $confirm_pwd) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($fullname)) {
        $errors[] = "Full Name is required";
    }
    
    if (empty($user)) {
        $errors[] = "Username is required";
    } elseif (strlen($user) < 3) {
        $errors[] = "Username must be at least 3 characters long";
    }
    
    // Check if username or email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$user, $contact]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Username or email already exists";
        }
    }
    
    // Insert into database if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($pwd, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, fullname, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$user, $contact, $hashed_password, $fullname])) {
            $success = "Account created successfully! Redirecting to login...";
            echo "<script>setTimeout(() => { window.location.href = 'signin.php'; }, 2000);</script>";
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram • Sign up</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #fff;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 350px;
        }

        .signup-box {
            background-color: #000;
            border: 1px solid #262626;
            padding: 40px;
            text-align: center;
        }

        .logo {
            font-family: 'Brush Script MT', cursive;
            font-size: 50px;
            font-weight: 400;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .tagline {
            color: #a8a8a8;
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 30px;
            line-height: 1.4;
        }

        .google-btn {
            background-color: #fff;
            color: #000;
            border: none;
            padding: 10px 20px;
            width: 100%;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
            transition: background-color 0.2s;
        }

        .google-btn:hover {
            background-color: #f0f0f0;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #a8a8a8;
            font-size: 13px;
            font-weight: 600;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #262626;
        }

        .divider::before {
            margin-right: 18px;
        }

        .divider::after {
            margin-left: 18px;
        }

        .form-group {
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 10px;
            background-color: #121212;
            border: 1px solid #262626;
            border-radius: 3px;
            color: #fff;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: #555;
        }

        input::placeholder {
            color: #737373;
        }

        .error-box {
            background-color: #1a1a1a;
            border: 1px solid #ed4956;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 15px;
            text-align: left;
        }

        .error-message {
            color: #ed4956;
            font-size: 12px;
            line-height: 1.5;
            margin: 3px 0;
        }

        .success-box {
            background-color: #1a3a1a;
            border: 1px solid #00c853;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .success-message {
            color: #00c853;
            font-size: 12px;
            line-height: 1.5;
        }

        .info-text {
            color: #a8a8a8;
            font-size: 12px;
            margin: 15px 0;
            line-height: 1.5;
        }

        .info-text a {
            color: #e0f1ff;
            text-decoration: none;
            font-weight: 600;
        }

        .info-text a:hover {
            text-decoration: underline;
        }

        .terms-text {
            color: #a8a8a8;
            font-size: 12px;
            margin: 15px 0 20px;
            line-height: 1.5;
        }

        .terms-text a {
            color: #e0f1ff;
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        .signup-btn {
            background-color: #4267B2;
            color: #fff;
            border: none;
            padding: 10px 20px;
            width: 100%;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .signup-btn:hover {
            background-color: #365899;
        }

        .login-box {
            background-color: #000;
            border: 1px solid #262626;
            padding: 25px;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .login-box a {
            color: #4267B2;
            text-decoration: none;
            font-weight: 600;
        }

        .login-box a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="signup-box">
            <div class="logo">Instagram</div>
            <p class="tagline">Sign up to see photos and videos from your friends.</p>
            
            <button class="google-btn" onclick="googleLogin()">
                <svg width="18" height="18" viewBox="0 0 18 18">
                    <path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/>
                    <path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z"/>
                    <path fill="#FBBC05" d="M3.964 10.71c-.18-.54-.282-1.117-.282-1.71s.102-1.17.282-1.71V4.958H.957C.347 6.173 0 7.548 0 9s.348 2.827.957 4.042l3.007-2.332z"/>
                    <path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/>
                </svg>
                Log in with Google
            </button>
            
            <div class="divider">OR</div>
            
            <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <div class="error-message">• <?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="success-box">
                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="contact" placeholder="Mobile Number or Email" 
                           value="<?php echo isset($contact) ? htmlspecialchars($contact) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <input type="text" name="fullname" placeholder="Full Name" 
                           value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" 
                           value="<?php echo isset($user) ? htmlspecialchars($user) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <div class="form-group">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                
                <p class="info-text">
                    People who use our service may have uploaded your contact information to Instagram. <a href="#">Learn More</a>
                </p>
                
                <p class="terms-text">
                    By signing up, you agree to our <a href="#">Terms</a>, <a href="#">Privacy Policy</a> and <a href="#">Cookies Policy</a>.
                </p>
                
                <button type="submit" class="signup-btn">Sign up</button>
            </form>
        </div>
        
        <div class="login-box">
            Have an account? <a href="signin.php">Log in</a>
        </div>
    </div>

    <script>
        function googleLogin() {
            // Mock Google Login - Simulates successful login
            alert('Google Login Simulation: Login Successful!');
            // Redirect to CRUD dashboard
            window.location.href = 'dashboard.php?login=google';
        }
    </script>
</body>
</html>