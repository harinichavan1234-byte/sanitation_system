<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Hub - Sanitation System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: white;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .subtitle {
            text-align: center;
            color: rgba(255,255,255,0.9);
            margin-bottom: 40px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .card-icon { font-size: 50px; margin-bottom: 15px; }
        .card h3 { margin-bottom: 10px; color: #333; }
        .card p { color: #666; font-size: 13px; }
        .btn-back {
            display: inline-block;
            padding: 12px 30px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            text-align: center;
        }
        .btn-back:hover { background: #f0f0f0; }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Public Information Hub</h1>
        <p class="subtitle">Join hands for a cleaner, healthier tomorrow</p>
        
        <div class="grid">
            <div class="card" onclick="alert('🏠 Home - Welcome to Sanitation Awareness System')">
                <div class="card-icon">🏠</div>
                <h3>Home</h3>
                <p>Welcome to the sanitation awareness platform</p>
            </div>
            <div class="card" onclick="alert('ℹ️ About - Learn about our mission to create a clean India')">
                <div class="card-icon">ℹ️</div>
                <h3>About</h3>
                <p>Know about our organization and mission</p>
            </div>
            <div class="card" onclick="alert('⚙️ Services - Waste collection, drainage cleaning, public toilets')">
                <div class="card-icon">⚙️</div>
                <h3>Services</h3>
                <p>Explore our comprehensive sanitation services</p>
            </div>
            <div class="card" onclick="alert('📧 Contact - Email: support@sanitation.com, Phone: 1800-123-4567')">
                <div class="card-icon">📧</div>
                <h3>Contact</h3>
                <p>Get in touch with our support team</p>
            </div>
            <div class="card" onclick="alert('📖 Guide - Step-by-step instructions to use our platform')">
                <div class="card-icon">📖</div>
                <h3>Guide</h3>
                <p>Step-by-step user guide and instructions</p>
            </div>
            <div class="card" onclick="alert('⚠️ Report - Please login as User to report issues')">
                <div class="card-icon">⚠️</div>
                <h3>Report</h3>
                <p>Report sanitation issues in your area</p>
            </div>
            <div class="card" onclick="alert('🚻 Nearby Restrooms - Feature coming soon. Please enable location.')">
                <div class="card-icon">🚻</div>
                <h3>Nearby Restrooms</h3>
                <p>Find public restrooms near you</p>
            </div>
            <div class="card" onclick="alert('🗺️ Maps - Interactive sanitation facility map coming soon')">
                <div class="card-icon">🗺️</div>
                <h3>Maps</h3>
                <p>View sanitation facilities on map</p>
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="../index.php" class="btn-back">← Back to Home</a>
        </div>
        
        <div class="footer">
            <p>© 2024 Swachh Bharat Mission | Clean India, Green India</p>
        </div>
    </div>
</body>
</html>