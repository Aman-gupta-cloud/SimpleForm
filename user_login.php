<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "simpleform_db", 3307);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!empty($email) && !empty($password)) {
        // Check if email exists
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: user_dashboard.php");
                exit;
            } else {
                $error = "❌ Incorrect password!";
            }
        } else {
            $error = "⚠ Email not found!";
        }
    } else {
        $error = "⚠ Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login | SimpleForm</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
    }

    .login-box {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        padding: 40px;
        width: 380px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        animation: fadeIn 1s ease forwards;
    }

    h2 {
        margin-bottom: 20px;
        color: #ff4b5c;
    }

    input {
        width: 85%;
        padding: 12px;
        margin: 10px 0;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        background: rgba(255,255,255,0.9);
        color: #333;
        outline: none;
    }

    input:focus {
        box-shadow: 0 0 10px rgba(255, 75, 92, 0.7);
    }

    button {
        width: 90%;
        padding: 12px;
        background: linear-gradient(to right, #ff4b5c, #ff6b6b);
        color: white;
        border: none;
        border-radius: 25px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    button:hover {
        transform: scale(1.05);
        background: linear-gradient(to right, #ff6b6b, #ff4b5c);
        box-shadow: 0 0 10px rgba(255, 75, 92, 0.8);
    }

    a {
        color: #00ffb3;
        text-decoration: none;
        display: block;
        margin-top: 10px;
        font-size: 14px;
    }

    a:hover {
        text-decoration: underline;
    }

    .error {
        color: #ff6b6b;
        font-weight: bold;
        margin-top: 10px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 User Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter your email" required><br>
            <input type="password" name="password" placeholder="Enter your password" required><br>
            <button type="submit">Login</button>
        </form>
        <p><a href="forgot_password.php" style="color:#FFD700;">Forgot Password?</a></p>

        <a href="register.php">📝 Don’t have an account? Register here</a>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>
