<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Sanitation System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        h1 { color: #4facfe; margin-bottom: 10px; }
        .subtitle { color: #666; margin-bottom: 30px; font-size: 14px; }
        .buttons { display: flex; flex-direction: column; gap: 15px; }
        .btn {
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: transform 0.3s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-register { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
        .btn-login { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
        .btn-back { background: #999; color: white; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>👑 Admin Portal</h1>
        <p class="subtitle">Administrative access panel</p>
        
        <div class="buttons">
            <a href="register.php" class="btn btn-register">📝 Admin Registration</a>
            <a href="login.php" class="btn btn-login">🔐 Admin Login</a>
            <a href="../index.php" class="btn btn-back">← Back to Home</a>
        </div>
    </div>
</body>
</html>