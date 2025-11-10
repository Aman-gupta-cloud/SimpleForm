<?php
session_start();

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: userlogin.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "simpleform_db", 3307);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$user_email = $_SESSION['user_email'];
$sql = "SELECT * FROM users WHERE email = '$user_email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | SimpleForm</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: white;
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    header {
        background: rgba(255, 255, 255, 0.1);
        padding: 20px;
        text-align: center;
        width: 100%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }

    header h1 {
        margin: 0;
        font-size: 28px;
    }

    .dashboard {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        padding: 40px;
        margin-top: 60px;
        width: 500px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        animation: fadeIn 1s ease;
    }

    .dashboard h2 {
        color: #ff4b5c;
    }

    .info {
        text-align: left;
        margin-top: 20px;
        line-height: 1.8;
    }

    .info strong {
        color: #ffd700;
    }

    .btn {
        display: inline-block;
        background: linear-gradient(to right, #ff4b5c, #b4161b);
        color: white;
        padding: 10px 20px;
        margin-top: 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn:hover {
        background: white;
        color: #b4161b;
        transform: scale(1.05);
        box-shadow: 0 0 10px #ff4b5c;
    }

    footer {
        margin-top: auto;
        padding: 20px;
        font-size: 14px;
        color: #aaa;
        background: rgba(255,255,255,0.05);
        width: 100%;
        text-align: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
    <header>
        <h1>👤 User Dashboard</h1>
    </header>

    <div class="dashboard">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 🎉</h2>

        <div class="info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Message:</strong> <?php echo htmlspecialchars($user['message']); ?></p>
            <p><strong>Registered On:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
        </div>

        <a href="user_logout.php" class="btn">🚪 Logout</a>
    </div>

    <footer>
        © 2025 SimpleForm | User Portal built with ❤️ in Navy & Red theme
    </footer>
</body>
</html>
