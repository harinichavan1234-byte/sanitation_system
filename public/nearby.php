<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nearby Restrooms | Sanitation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="public-nav">
    <div class="public-nav-container">
        <a href="index.php" class="public-logo">Sanitation System</a>
        <ul class="public-nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="guide.php">Guide</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="nearby.php">Nearby Restrooms</a></li>
            <li><a href="maps.php">Maps</a></li>
        </ul>
    </div>
</nav>

<div class="public-container">
    <div class="public-section">
        <h2>Nearby Public Restrooms</h2>
        <p>Click the button below to find restrooms near your location</p>
        <button class="btn-primary" onclick="findNearbyRestrooms()" style="margin-bottom:20px">Find Restrooms Near Me</button>
        <div id="restroomResults" class="public-cards-grid"></div>
    </div>
</div>

<footer class="public-footer">
    <p>© 2024 Sanitation Awareness System | Swachh Bharat Mission</p>
</footer>

<script>
function findNearbyRestrooms() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            var restrooms = [
                { name: "Central Park Public Restroom", distance: "200m", address: "Near Main Gate, Central Park", rating: "4.5" },
                { name: "Metro Station Restroom", distance: "450m", address: "Platform 1, City Metro Station", rating: "4.2" },
                { name: "Shopping Mall Restroom", distance: "800m", address: "3rd Floor, City Mall", rating: "4.8" },
                { name: "Bus Stand Public Toilet", distance: "1.2km", address: "Main Bus Stand, Sector 5", rating: "4.0" }
            ];
            
            var container = document.getElementById('restroomResults');
            var html = '';
            for(var i = 0; i < restrooms.length; i++) {
                html += '<div class="public-info-card">';
                html += '<h3>' + restrooms[i].name + '</h3>';
                html += '<p>Address: ' + restrooms[i].address + '</p>';
                html += '<p>Rating: ' + restrooms[i].rating + '/5</p>';
                html += '<p>Distance: ' + restrooms[i].distance + ' away</p>';
                html += '</div>';
            }
            container.innerHTML = html;
        },
        function(error) {
            alert('Unable to get your location. Please enable location access.');
        }
    );
}
</script>

</body>
</html>