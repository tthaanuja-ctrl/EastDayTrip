<?php

session_start();


// ==========================================
// ADMIN LOGIN PROTECTION
// ==========================================

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {

    header("Location: admin_login.php");
    exit();

}


// ==========================================
// DATABASE CONNECTION
// ==========================================

require_once "../db.php";


$sql = "SELECT * FROM places ORDER BY id ASC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>


<body>


<header>

    <div class="logo">
        East DayTrip - Admin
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

        <a href="logout.php">
            Logout
        </a>

    </nav>

</header>


<main>

<section class="places-section">


    <h1>
        Admin Panel
    </h1>


    <p class="intro">
        Manage tourist places for East DayTrip.
    </p>


    <!-- ==========================================
         ADD NEW PLACE
         ========================================== -->

    <div style="margin-bottom: 20px;">

        <a href="add_place.php"
           class="button">

            + Add New Tourist Place

        </a>

    </div>


    <!-- ==========================================
         TOURIST PLACES
         ========================================== -->

    <div class="places-container">


        <?php

        if ($result && $result->num_rows > 0) {

            while ($place = $result->fetch_assoc()) {

        ?>


                <div class="place-card">


                    <h2>

                        <?php

                        echo htmlspecialchars(
                            $place['name']
                        );

                        ?>

                    </h2>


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
                            Location:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $place['location']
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
                            Travel Time:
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


                    <!-- ==================================
                         EDIT
                         ================================== -->

                    <a
                        href="edit_place.php?id=<?php
                            echo $place['id'];
                        ?>"
                        class="button"
                    >

                        Edit

                    </a>


                    <!-- ==================================
                         DELETE
                         ================================== -->

                    <a
                        href="delete_place.php?id=<?php
                            echo $place['id'];
                        ?>"
                        class="button"

                        onclick="return confirm(
                            'Are you sure you want to delete this place?'
                        );"
                    >

                        Delete

                    </a>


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


</section>

</main>


</body>

</html>