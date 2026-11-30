<?php

require_once "../db.php";

$sql = "SELECT * FROM places ORDER BY id ASC";
$result = $conn->query($sql);

$selectedPlaces = [];
$totalDistance = 0;
$totalTravelTime = 0;


// ==========================================
// GOOGLE MAPS LINKS
// ==========================================

$googleMapsLinks = [

    // 1 - Kaluthavalai Swayampu Linga Pillayar Temple
    1 => "https://maps.app.goo.gl/FsFFWDnmCyKk4DLt7",

    // 2 - Kokkaddicholai Thanthonreeswarar Temple
    2 => "https://maps.app.goo.gl/5pWpxvgKjWAWm52C7",

    // 3 - Al-Aqsa Grand Jumma Masjid
    3 => "https://maps.app.goo.gl/FAqnXFtjgaGBUHqe8",

    // 4 - Kaluwanchikudy Beach
    4 => "https://maps.app.goo.gl/ea6Hx48Hg7ezVWfe9",

    // 5 - Zion Church, Thalankudah
    5 => "https://maps.app.goo.gl/7q3ZVj7nBUFbFAJ69",

    // 6 - Heritage Museum, Kattankudy
    6 => "https://maps.app.goo.gl/zYrjmpmGYNgtHJXu5",

    // 8 - Maruthamunai Lighthouse
    8 => "https://maps.app.goo.gl/9rnA2qtNG4BoAXM9A",

    // 9 - Kirankulam Bird Sanctuary
    9 => "https://maps.app.goo.gl/Ld5QBD18Z1YEh7PW8",

    // 10 - Moon Village Hotel
    10 => "https://maps.app.goo.gl/N6cnGFQK9umDoNtK8",

    // 11 - Vivekananda Garden / Park
    11 => "https://maps.app.goo.gl/HaUJwoSrDRx15yC38"

];


// ==========================================
// SELECTED PLACES
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST["selected_places"])) {

        $ids = $_POST["selected_places"];

        foreach ($ids as $id) {

            $id = (int)$id;

            $placeSql = "SELECT * FROM places WHERE id = $id";
            $placeResult = $conn->query($placeSql);

            if ($placeResult && $placeResult->num_rows > 0) {

                $place = $placeResult->fetch_assoc();

                $selectedPlaces[] = $place;

                $totalDistance += (float)$place["distance"];

                $totalTravelTime += (int)$place["travel_time"];
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Day Planner - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">


    <style>

        /* ==========================================
           ADMIN LOGIN BUTTON - PURPLE
           ========================================== */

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


        /* ==========================================
           VIEW LOCATION BUTTON
           ========================================== */

        .location-button {

            display: inline-block;

            padding: 8px 14px;

            background-color: #64b5f6;

            color: white;

            text-decoration: none;

            border-radius: 5px;

            font-weight: bold;

            margin-top: 8px;

        }


        .location-button:hover {

            background-color: #42a5f5;

        }

    </style>

</head>


<body>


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
        Create Your One-Day Trip
    </h1>


    <p class="intro">

        Select the places you would like to visit
        and create a simple one-day travel plan.

    </p>


    <!-- ==========================================
         PLACE SELECTION
         ========================================== -->


    <form method="POST"
          action="dayplanner.php">


        <div class="places-container">


            <?php

            if ($result && $result->num_rows > 0) {

                while ($place = $result->fetch_assoc()) {

                    ?>

                    <div class="place-card">


                        <label>

                            <input
                                type="checkbox"
                                name="selected_places[]"
                                value="<?php echo $place['id']; ?>"
                            >

                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $place['name']
                                );

                                ?>

                            </strong>

                        </label>


                        <p>

                            <strong>
                                Category:
                            </strong>

                            <?php

                            echo htmlspecialchars(
                                $place['category']
                            );

                            ?>

                        </p>


                        <p>

                            <strong>
                                Distance:
                            </strong>

                            <?php

                            echo htmlspecialchars(
                                $place['distance']
                            );

                            ?>

                            km

                        </p>


                        <p>

                            <strong>
                                Estimated Travel Time:
                            </strong>

                            <?php

                            echo htmlspecialchars(
                                $place['travel_time']
                            );

                            ?>

                            minutes

                        </p>


                        <p>

                            <?php

                            echo htmlspecialchars(
                                $place['description']
                            );

                            ?>

                        </p>


                    </div>

                    <?php

                }

            } else {

                ?>

                <p>
                    No tourist places available.
                </p>

                <?php

            }

            ?>

        </div>


        <button type="submit"
                class="button">

            Create One-Day Plan

        </button>


    </form>



    <!-- ==========================================
         GENERATED DAY PLAN
         ========================================== -->


    <?php if (!empty($selectedPlaces)) { ?>


        <section class="places-section">


            <h2>
                Your One-Day Plan
            </h2>


            <p class="intro">

                Selected places for your planned visit:

            </p>



            <?php

            $planNumber = 1;


            foreach ($selectedPlaces as $place) {

                ?>


                <div class="place-card">


                    <h2>

                        <?php

                        echo $planNumber;

                        ?>.


                        <?php

                        echo htmlspecialchars(
                            $place["name"]
                        );

                        ?>

                    </h2>



                    <p>

                        <strong>
                            Category:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $place["category"]
                        );

                        ?>

                    </p>



                    <p>

                        <strong>
                            Distance:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $place["distance"]
                        );

                        ?>

                        km

                    </p>



                    <p>

                        <strong>
                            Estimated Travel Time:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $place["travel_time"]
                        );

                        ?>

                        minutes

                    </p>



                    <p>

                        <?php

                        echo htmlspecialchars(
                            $place["description"]
                        );

                        ?>

                    </p>



                    <!-- ==================================
                         VIEW LOCATION BUTTON
                         ================================== -->


                    <?php

                    if (
                        isset(
                            $googleMapsLinks[
                                $place["id"]
                            ]
                        )
                    ) {

                        ?>

                        <a

                            class="location-button"

                            href="<?php

                            echo htmlspecialchars(
                                $googleMapsLinks[
                                    $place["id"]
                                ]
                            );

                            ?>"

                            target="_blank"

                            rel="noopener noreferrer"

                        >

                            📍 View Location

                        </a>


                        <?php

                    }

                    ?>


                </div>


                <?php

                $planNumber++;

            }

            ?>



            <!-- ==========================================
                 PLAN SUMMARY
                 ========================================== -->


            <div class="place-card">


                <h2>
                    Plan Summary
                </h2>


                <p>

                    <strong>
                        Number of Selected Places:
                    </strong>

                    <?php

                    echo count($selectedPlaces);

                    ?>

                </p>


                <p>

                    <strong>
                        Total Distance:
                    </strong>

                    <?php

                    echo number_format(
                        $totalDistance,
                        1
                    );

                    ?>

                    km

                </p>


                <p>

                    <strong>
                        Total Estimated Travel Time:
                    </strong>

                    <?php

                    echo $totalTravelTime;

                    ?>

                    minutes

                </p>


            </div>


        </section>


    <?php } ?>


</section>

</main>


</body>

</html>