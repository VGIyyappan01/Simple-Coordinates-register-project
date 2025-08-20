<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration with Location</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <!-- <link rel="stylesheet" href="style.css"> -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: left;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="number"], input[type="time"], input[type="tel"] {
            width: 30%;
            padding: 10px;
            border: 1px solid #000;
            border-radius: 4px;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .message {
            text-align: center;
            font-size: 1.2em;
            color: #28a745;
        }
        .error {
            text-align: center;
            font-size: 1.2em;
            color: red;
        }
        #map {
            height: 400px; 
            width: 100%; 
            border-radius: 8px; 
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto; 
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%; 
            max-width: 800px; 
            border-radius: 8px; 
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Admin Registration</h1>

    <form id="registerform" method="POST" action="save_coordinates6.php">
        <!-- Company Information Fields -->
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" id="company_name" name="company_name" required>
        </div>
        <div class="form-group">
            <label for="billing_name">Billing Name</label>
            <input type="text" id="billing_name" name="billing_name" required>
        </div>
        <div class="form-group">
            <label for="gst_name">GST Name</label>
            <input type="text" id="gst_name" name="gst_name" required>
        </div>
        <div class="form-group">
            <label for="address1">Address 1</label>
            <input type="text" id="address1" name="address1" required>
        </div>
        <div class="form-group">
            <label for="address2">Address 2</label>
            <input type="text" id="address2" name="address2" required>
        </div>
        <div class="form-group">
            <label for="district">District</label>
            <input type="text" id="district" name="district" required>
        </div>
        <div class="form-group">
            <label for="country">Country</label>
            <input type="text" id="country" name="country" required>
        </div>
        <div class="form-group">
            <label for="no_of_slot">Number of Slots</label>
            <input type="number" id="no_of_slot" name="no_of_slot" required min="1">
        </div>
        <div class="form-group">
            <label for="pincode">Pincode</label>
            <input type="text" id="pincode" name="pincode" required pattern="[0-9]{6}">
        </div>
        <div class="form-group">
            <label for="phone_number">Phone Number</label>
            <input type="tel" id="phone_number" name="phone_number" required pattern="[0-9]{10}">
        </div>
        <div class="form-group">
            <label for="watsapp_number">WhatsApp Number</label>
            <input type="tel" id="watsapp_number" name="watsapp_number" required pattern="[0-9]{10}">
        </div>

        <!-- Latitude and Longitude Fields (Automatically Filled) -->
        <div class="form-group">
            <label for="latitude">Latitude</label>
            <input type="text" id="latitude" name="latitude" readonly>
        </div>
        <div class="form-group">
            <label for="longitude">Longitude</label>
            <input type="text" id="longitude" name="longitude" readonly>
        </div>

        <!-- Other Fields -->
        <div class="form-group">
            <label for="price_duration">Price Duration</label>
            <input type="text" id="price_duration" name="price_duration">
        </div>

        <!-- Browse Map Button -->
        <button type="button" id="browseMapBtn">Browse Map</button>

        <button type="submit">Register</button><br><br>
        <div id="response"></div>
    </form>
</div>

<!-- Map Modal for Coordinate Selection -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">×</span>
        <div id="map"></div>
    </div>
</div>

<script>
var modal = document.getElementById("myModal");
var span = document.getElementsByClassName("close")[0];
var map, marker;

// Open modal and get the current location when the "Browse Map" button is clicked
document.getElementById('browseMapBtn').addEventListener('click', function() {
    modal.style.display = "block"; // Open modal

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                initMap(lat, lng); // Initialize map with current location
                updateCoordinates(lat, lng); // Update latitude and longitude fields
            },
            function(error) {
                handleLocationError(error);
                // Fallback to default coordinates (example: India)
                var defaultLat = 22.553098942095836;
                var defaultLng = 79.43276147336508;
                initMap(defaultLat, defaultLng); // Load map with fallback coordinates
                updateCoordinates(defaultLat, defaultLng);
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    } else {
        // If geolocation is not supported, use default coordinates
        var defaultLat = 22.553098942095836;
        var defaultLng = 79.43276147336508;
        initMap(defaultLat, defaultLng);
        updateCoordinates(defaultLat, defaultLng);
    }
});

// Close the modal when the 'x' button is clicked
span.onclick = function() {
    modal.style.display = "none";
}

// Close the modal if clicking outside it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Function to initialize the map
function initMap(lat, lng) {
    if (map) {
        map.remove(); // Remove any existing map instance to avoid multiple maps
    }
    map = L.map('map').setView([lat, lng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    marker = L.marker([lat, lng]).addTo(map);

    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker(e.latlng).addTo(map);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });
}

// Function to update latitude and longitude fields
function updateCoordinates(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
}

// Handle geolocation errors
function handleLocationError(error) {
    switch(error.code) {
        case error.PERMISSION_DENIED:
            alert("User denied the request for Geolocation.");
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Location information is unavailable.");
            break;
        case error.TIMEOUT:
            alert("The request to get user location timed out.");
            break;
        case error.UNKNOWN_ERROR:
            alert("An unknown error occurred.");
            break;
    }
}
</script>

</body>
</html>
