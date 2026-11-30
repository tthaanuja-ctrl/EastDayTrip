<?php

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

    <title>Tourist Places - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">


    <style>

        /* ==============================
           SEARCH AND FILTER
           ============================== */

        .search-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }


        #searchInput {
            width: 300px;
            height: 45px;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }


        #categoryFilter {
            width: 300px;
            height: 45px;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            background: white;
        }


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
            background-color: #c79c10 !important;
            color: #ffffff !important;
        }


        /* ==============================
           NO RESULTS
           ============================== */

        .no-results {
            display: none;
            padding: 20px;
            text-align: center;
            font-weight: bold;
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


<!-- ==============================
     MAIN CONTENT
     ============================== -->

<main>

<section class="places-section">


    <h1>
        Explore Tourist Places
    </h1>


    <p class="intro">

        Discover local tourist attractions within a 25 km radius
        of Paddiruppu, Kaluwanchikudy.

    </p>


    <!-- ==============================
         SEARCH AND CATEGORY FILTER
         ============================== -->

    <div class="search-filter">


        <input
            type="text"
            id="searchInput"
            placeholder="Search tourist places..."
        >


        <select id="categoryFilter">

            <option value="all">
                All Categories
            </option>


            <option value="religious">
                Religious / Cultural
            </option>


            <option value="nature">
                Nature / Recreation
            </option>


            <option value="heritage">
                Heritage
            </option>


            <option value="museum">
                Museum / Cultural
            </option>


            <option value="scenic">
                Heritage / Scenic
            </option>


            <option value="dining">
                Restaurant / Dining
            </option>


            <option value="recreational">
                Recreational / Public Place
            </option>

        </select>

    </div>


    <!-- ==============================
         TOURIST PLACES
         ============================== -->

    <div class="places-container"
         id="placesContainer">


        <?php

        if ($result && $result->num_rows > 0) {

            while ($place = $result->fetch_assoc()) {

        ?>


                <div class="place-card"

                     data-name="<?php
                     echo htmlspecialchars(
                         strtolower($place['name'])
                     );
                     ?>"

                     data-category="<?php
                     echo htmlspecialchars(
                         strtolower($place['category'])
                     );
                     ?>">


                    <!-- PLACE IMAGE -->

                    <?php if (!empty($place['image'])) { ?>

                        <img
                            src="../images/EAST DAY TRIP PHOTOS/<?php
                            echo rawurlencode(
                                $place['image']
                            );
                            ?>"
                            alt="<?php
                            echo htmlspecialchars(
                                $place['name']
                            );
                            ?>"
                            class="place-image"
                        >

                    <?php } ?>


                    <!-- PLACE NAME -->

                    <h2>

                        <?php

                        echo htmlspecialchars(
                            $place['name']
                        );

                        ?>

                    </h2>


                    <!-- CATEGORY -->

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


                    <!-- DISTANCE -->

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


                    <!-- TRAVEL TIME -->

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


                    <!-- DESCRIPTION -->

                    <p>

                        <?php

                        echo htmlspecialchars(
                            $place['description']
                        );

                        ?>

                    </p>


                    <!-- LOCATION -->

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


                </div>


        <?php

            }

        } else {

        ?>


            <p>
                No tourist places found.
            </p>


        <?php

        }

        ?>


    </div>


    <!-- ==============================
         NO SEARCH RESULTS MESSAGE
         ============================== -->

    <p class="no-results"
       id="noResults">

        No tourist places match your search.

    </p>


</section>

</main>


<!-- ==============================
     SEARCH AND FILTER JAVASCRIPT
     ============================== -->

<script>


const searchInput =
    document.getElementById("searchInput");


const categoryFilter =
    document.getElementById("categoryFilter");


const placeCards =
    document.querySelectorAll(".place-card");


const noResults =
    document.getElementById("noResults");


function filterPlaces() {


    const searchText =
        searchInput.value
        .toLowerCase()
        .trim();


    const selectedCategory =
        categoryFilter.value
        .toLowerCase();


    let visiblePlaces = 0;


    placeCards.forEach(function(card) {


        const name =
            card.dataset.name;


        const category =
            card.dataset.category;


        /* SEARCH CONDITION */

        const matchesSearch =
            name.includes(searchText);


        /* CATEGORY CONDITION */

        let matchesCategory = true;


        if (selectedCategory !== "all") {


            if (selectedCategory === "religious") {

                matchesCategory =
                    category.includes("religious") ||
                    category.includes("cultural");

            }


            else if (selectedCategory === "nature") {

                matchesCategory =
                    category.includes("nature") ||
                    category.includes("recreation");

            }


            else if (selectedCategory === "heritage") {

                matchesCategory =
                    category.includes("heritage");

            }


            else if (selectedCategory === "museum") {

                matchesCategory =
                    category.includes("museum");

            }


            else if (selectedCategory === "scenic") {

                matchesCategory =
                    category.includes("scenic");

            }


            else if (selectedCategory === "dining") {

                matchesCategory =
                    category.includes("dining");

            }


            else if (selectedCategory === "recreational") {

                matchesCategory =
                    category.includes("recreational") ||
                    category.includes("public");

            }

        }


        /* SHOW / HIDE PLACE CARD */

        if (
            matchesSearch &&
            matchesCategory
        ) {

            card.style.display = "";

            visiblePlaces++;

        }

        else {

            card.style.display = "none";

        }

    });


    /* NO RESULTS MESSAGE */

    if (visiblePlaces === 0) {

        noResults.style.display = "block";

    }

    else {

        noResults.style.display = "none";

    }

}


/* SEARCH WHILE TYPING */

searchInput.addEventListener(
    "input",
    filterPlaces
);


/* FILTER WHEN CATEGORY CHANGES */

categoryFilter.addEventListener(
    "change",
    filterPlaces
);


</script>


</body>

</html>