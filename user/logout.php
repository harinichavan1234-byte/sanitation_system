
<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out | Sanitation Awareness System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logout-container {
            text-align: center;
            background: white;
            border-radius: 30px;
            padding: 50px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .logout-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .logout-icon i {
            font-size: 50px;
            color: white;
        }

        .logout-container h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .logout-container p {
            color: #666;
            margin-bottom: 30px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e0e0e0;
            border-top-color: #f5576c;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin: 20px 0;
            overflow: hidden;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            animation: fillProgress 2s ease forwards;
        }

        @keyframes fillProgress {
            from {
                width: 0%;
            }
            to {
                width: 100%;
            }
        }

        .btn-manual {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .btn-manual:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
        }

        .options {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .options a {
            color: #999;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .options a:hover {
            color: #f5576c;
        }
    </style>
</head>
<body>

<div class="logout-container">
    <div class="logout-icon">
        <i class="fas fa-sign-out-alt"></i>
    </div>
    <h2>Goodbye!</h2>
    <p>You are being securely logged out of your account</p>
    
    <div class="spinner"></div>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>
    
    <p style="font-size: 14px; margin-top: 20px;">
        <i class="fas fa-spinner fa-pulse"></i> Redirecting to home page...
    </p>
    
    <div class="options">
        <a href="#" onclick="stayLoggedIn()">Stay Logged In</a>
        <a href="../index.html">Go to Homepage</a>
        <a href="login.html">Login Again</a>
    </div>
</div>

<script>
    // Clear user session
    function performLogout() {
        // Clear all user-related data from localStorage
        localStorage.removeItem('userLoggedIn');
        localStorage.removeItem('currentUser');
        localStorage.removeItem('rememberedUser');
        
        // Clear session storage if any
        sessionStorage.clear();
        
        console.log('User logged out successfully');
    }
    
    // Stay logged in (cancel logout)
    function stayLoggedIn() {
        // Check if user session exists
        if (localStorage.getItem('userLoggedIn') === 'true') {
            window.location.href = 'dashboard.html';
        } else {
            window.location.href = 'login.html';
        }
    }
    
    // Perform logout immediately
    performLogout();
    
    // Redirect after 3 seconds
    setTimeout(function() {
        window.location.href = '../index.html';
    }, 3000);
    
    // Prevent back button from restoring session
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };
</script>
</body>
</html>