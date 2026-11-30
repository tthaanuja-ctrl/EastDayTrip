<?php

require_once "../db.php";

$sql = "SELECT * FROM places ORDER BY id ASC";
$result = $conn->query($sql);

$places = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {
        $places[] = $row;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Map - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">


    <style>

        /* ==============================
           ADMIN LOGIN BUTTON
           ============================== */

        header nav a.admin-login-btn {
            background-color: #8e44ad !important;
            color: #ffffff !important;

            padding: 10px 16px !important;

            border-radius: 6px !important;

            text-decoration: none !important;

            font-weight: bold !important;

            display: inline-block !important;
        }


        header nav a.admin-login-btn:hover {
            background-color: #732d91 !important;
            color: #ffffff !important;
        }


        /* ==============================
           HOME LOCATION - SMALL RED POINT
           ============================== */

        .home-marker {

            background-color: red;

            width: 20px;
            height: 18px;

            border-radius: 50%;

            border: 2px solid white;

            box-shadow: 0 0 3px rgba(0,0,0,0.4);

        }


        /* ==============================
           VIEW LOCATION BUTTON
           LIGHT BLUE
           ============================== */

        .location-button {

            display: inline-block;

            padding: 8px 12px;

            background-color: #64b5f6;

            color: white;

            text-decoration: none;

            border-radius: 5px;

            font-weight: bold;

            cursor: pointer;

        }


        /* ==============================
           BUTTON HOVER
           ============================== */

        .location-button:hover {

            background-color: #42a5f5;

        }

    </style>

</head>


<body>


<!-- ==============================
     HEADER
     ============================== -->

<header>

    <div class="logo">
        East DayTrip
    </div>


    <nav>

        <a href="../index.php">
            Home
        </a>


        <a href="places.php">
            Places
        </a>


        <a href="map.php">
            Map
        </a>


        <a href="dayplanner.php">
            Day Planner
        </a>


        <a href="traveltips.php">
            Travel Tips
        </a>


        <a href="admin_login.php"
           class="admin-login-btn">
            Admin Login
        </a>

    </nav>

</header>


<main>

<section class="places-section">


    <h1>
        Tourist Places Map
    </h1>


    <p class="intro">

        Explore local tourist places around
        Kaluwanchikudy.

    </p>


    <!-- MAP -->

    <div id="map"></div>


</section>

</main>


<!-- Leaflet JavaScript -->

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


<script>


// ==========================================
// HOME / REFERENCE LOCATION
// ==========================================

const homeLocation = [7.513350, 81.781696];

const map = L.map('map').setView(homeLocation, 11);


// ==========================================
// OPENSTREETMAP
// ==========================================

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);


// ==========================================
// RED HOME MARKER
// ==========================================

const homeIcon = L.divIcon({

    className: '',

    html: '<div class="home-marker"></div>',

    iconSize: [24, 24],

    iconAnchor: [12, 12]

});


L.marker(homeLocation, {

    icon: homeIcon

})
.addTo(map)

.bindPopup(

    "<b>Starting / Reference Location</b><br>" +

    "Paddiruppu, Kaluwanchikudy<br><br>" +

    "Project reference location."

);


// ==========================================
// GOOGLE MAPS LINKS
// ==========================================

const googleMapsLinks = {


    // 1 - Kaluthavalai Swayampu Linga
    1:
    "https://maps.app.goo.gl/FsFFWDnmCyKk4DLt7",


    // 2 - Kokkaddicholai Thanthonreeswarar Temple
    2:
    "https://maps.app.goo.gl/5pWpxvgKjWAWm52C7",


    // 3 - Al-Aqsa Grand Jumma Masjid
    3:
    "https://maps.app.goo.gl/FAqnXFtjgaGBUHqe8",


    // 4 - Kaluwanchikudy Beach
    4:
    "https://maps.app.goo.gl/ea6Hx48Hg7ezVWfe9",


    // 5 - Zion Church, Thalankudah
    5:
    "https://maps.app.goo.gl/7q3ZVj7nBUFbFAJ69",


    // 6 - Heritage Museum, Kattankudy
    6:
    "https://maps.app.goo.gl/zYrjmpmGYNgtHJXu5",


    // 8 - Maruthamunai Lighthouse
    8:
    "https://maps.app.goo.gl/9rnA2qtNG4BoAXM9A",


    // 9 - Kirankulam Bird Sanctuary
    9:
    "https://maps.app.goo.gl/Ld5QBD18Z1YEh7PW8",


    // 10 - Moon Village Hotel
    10:
    "https://maps.app.goo.gl/N6cnGFQK9umDoNtK8",


    // 11 - Vivekananda Garden / Park
    11:
    "https://maps.app.goo.gl/HaUJwoSrDRx15yC38"

};


// ==========================================
// TOURIST PLACES FROM DATABASE
// ==========================================

const places =
    <?php echo json_encode($places); ?>;


places.forEach(function(place) {


    // GET LATITUDE AND LONGITUDE

    const latitude =
        parseFloat(place.latitude);


    const longitude =
        parseFloat(place.longitude);


    // CHECK COORDINATES

    if (
        !isNaN(latitude) &&
        !isNaN(longitude)
    ) {


        // GET GOOGLE MAPS LINK

        const googleMapsLink =
            googleMapsLinks[place.id];


        // CREATE TOURIST PLACE MARKER

        L.marker([
            latitude,
            longitude
        ])

        .addTo(map)


        // POPUP INFORMATION

        .bindPopup(

            "<b>" +
            place.name +
            "</b><br><br>" +


            "<strong>Category:</strong> " +
            place.category +
            "<br><br>" +


            "<strong>Distance:</strong> " +
            place.distance +
            " km" +
            "<br><br>" +


            "<strong>Estimated Travel Time:</strong> " +
            place.travel_time +
            " minutes" +
            "<br><br>" +


            place.description +
            "<br><br>" +


            // VIEW LOCATION BUTTON

            "<a class='location-button' " +

            "href='" +
            googleMapsLink +
            "' " +

            "target='_blank'>" +

            "📍 View Location" +

            "</a>"

        );

    }

});


</script>


</body>

</html>