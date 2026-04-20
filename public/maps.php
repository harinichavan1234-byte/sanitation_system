<?php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Sanitation Maps</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #1a535c;
            margin-bottom: 10px;
        }
        p {
            color: #666;
            margin-bottom: 20px;
        }
        .btn {
            background: linear-gradient(135deg, #1a535c, #4ecdc4);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        #map {
            height: 500px;
            margin-top: 20px;
            border-radius: 15px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
    <link rel='stylesheet' href='https://unpkg.com/leaflet@1.9.4/dist/leaflet.css' />
    <script src='https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'></script>
</head>
<body>
    <div class='container'>
        <div class='success'>
            ✅ Map page is working! Your setup is correct.
        </div>
        <h1>Sanitation Facilities Map</h1>
        <p>Click the button below to find your location on the map.</p>
        <button class='btn' onclick='showMyLocation()'>📍 Show My Location</button>
        <button class='btn' onclick='resetMap()'>🗺️ Reset Map</button>
        <div id='map'></div>
    </div>

    <script>
        let map;
        let userMarker;
        
        function initMap() {
            map = L.map('map').setView([20.5937, 78.9629], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Add sample markers
            L.marker([28.6139, 77.2090]).bindPopup('<b>Central Park Restroom</b><br>📍 Near Main Gate').addTo(map);
            L.marker([19.0760, 72.8777]).bindPopup('<b>Mumbai Cleaning Station</b><br>📍 Andheri East').addTo(map);
            L.marker([13.0827, 80.2707]).bindPopup('<b>Chennai Waste Point</b><br>📍 Marina Beach').addTo(map);
        }
        
        function showMyLocation() {
            if (!navigator.geolocation) {
                alert('Geolocation not supported');
                return;
            }
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    map.setView([lat, lng], 15);
                    
                    if (userMarker) {
                        map.removeLayer(userMarker);
                    }
                    
                    userMarker = L.marker([lat, lng]).addTo(map);
                    userMarker.bindPopup('<b>📍 You are here!</b>').openPopup();
                },
                function() {
                    alert('Please allow location access');
                }
            );
        }
        
        function resetMap() {
            map.setView([20.5937, 78.9629], 5);
        }
        
        initMap();
    </script>
</body>
</html>";
?>