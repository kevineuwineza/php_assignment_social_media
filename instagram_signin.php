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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $pwd = $_POST['password'] ?? '';
    
    // Validation
    if (empty($login_input)) {
        $errors[] = "Username or Email is required";
    }
    
    if (empty($pwd)) {
        $errors[] = "Password is required";
    }
    
    // Check credentials
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            $errors[] = "Account not found. Please check your username or email.";
        } else {
            if (password_verify($pwd, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['login_type'] = 'normal';
                
                // Redirect to CRUD dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $errors[] = "Wrong password. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instagram • Log in</title>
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

        .login-box {
            background-color: #000;
            border: 1px solid #262626;
            padding: 40px;
            text-align: center;
        }

        .logo {
            font-family: 'Brush Script MT', cursive;
            font-size: 50px;
            font-weight: 400;
            margin-bottom: 40px;
            letter-spacing: 1px;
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
            margin-bottom: 8px;
        }

        input[type="text"],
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

        .login-btn {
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
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #365899;
        }

        .forgot-password {
            margin-top: 15px;
        }

        .forgot-password a {
            color: #e0f1ff;
            text-decoration: none;
            font-size: 12px;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .signup-box {
            background-color: #000;
            border: 1px solid #262626;
            padding: 25px;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .signup-box a {
            color: #4267B2;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-box a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <div class="logo">Instagram</div>
            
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
            
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="login_input" 
                           placeholder="Username or Email" 
                           value="<?php echo isset($login_input) ? htmlspecialchars($login_input) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <button type="submit" class="login-btn">Log in</button>
            </form>
            
            <div class="forgot-password">
                <a href="#">Forgot password?</a>
            </div>
        </div>
        
        <div class="signup-box">
            Don't have an account? <a href="signup.php">Sign up</a>
        </div>
    </div>

    <script>
        function googleLogin() {
            // Mock Google Login - Simulates successful login
            alert('Google Login Simulation: Login Successful!');
            // Redirect to CRUD dashboard
            window.location.href = 'dashboard.php?login=google&username=google_user';
        }
    </script>
</body>
</html>