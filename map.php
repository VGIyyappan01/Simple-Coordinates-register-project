<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Maps Location Picker</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
    </style>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script> <!-- Replace with your Google Maps API key -->
    <script>
        let map, marker;

        function initMap() {
            const initialLocation = { lat: -34.397, lng: 150.644 }; // Default location, you can set it to any coordinates
            map = new google.maps.Map(document.getElementById("map"), {
                center: initialLocation,
                zoom: 6,
            });

            // Initialize marker
            marker = new google.maps.Marker({
                position: initialLocation,
                map: map,
                draggable: true
            });

            // Add click event listener on the map
            map.addListener("click", (event) => {
                const latLng = event.latLng;
                placeMarker(latLng);
            });

            // Update marker when dragged
            google.maps.event.addListener(marker, 'dragend', function () {
                const latLng = marker.getPosition();
                document.getElementById("latitude").value = latLng.lat();
                document.getElementById("longitude").value = latLng.lng();
            });
        }

        // Place a marker on the clicked location and update form values
        function placeMarker(latLng) {
            marker.setPosition(latLng);
            document.getElementById("latitude").value = latLng.lat();
            document.getElementById("longitude").value = latLng.lng();
        }
    </script>
</head>
<body onload="initMap()">
    <h3>Choose Location on Map</h3>

    <div id="map"></div>

    <form method="POST">
        <label>Latitude:</label>
        <input type="text" id="latitude" name="latitude" readonly><br><br>
        <label>Longitude:</label>
        <input type="text" id="longitude" name="longitude" readonly><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve the latitude and longitude from the form submission
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];

        // Output the latitude and longitude
        if (!empty($latitude) && !empty($longitude)) {
            echo "<h4>Submitted Coordinates:</h4>";
            echo "Latitude: " . htmlspecialchars($latitude) . "<br>";
            echo "Longitude: " . htmlspecialchars($longitude) . "<br>";
        } else {
            echo "<h4 style='color:red;'>Please choose a location on the map first!</h4>";
        }
    }
    ?>
</body>
</html>
