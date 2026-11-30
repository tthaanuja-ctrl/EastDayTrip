<?php

require_once "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $distance = (float) $_POST["distance"];
    $travel_time = (int) $_POST["travel_time"];
    $location = trim($_POST["location"]);
    $latitude = (float) $_POST["latitude"];
    $longitude = (float) $_POST["longitude"];

    $sql = "INSERT INTO places
            (name, category, description, distance, travel_time, location, latitude, longitude)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssdisdd",
        $name,
        $category,
        $description,
        $distance,
        $travel_time,
        $location,
        $latitude,
        $longitude
    );

    if ($stmt->execute()) {

        $message = "Tourist place added successfully!";

    } else {

        $message = "Error: " . $conn->error;

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Tourist Place - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">

    <style>

        .form-container {

            max-width: 650px;

            margin: 30px auto;

            background: white;

            padding: 25px;

            border-radius: 10px;

            box-shadow: 0 2px 10px rgba(0,0,0,0.1);

        }

        .form-group {

            margin-bottom: 18px;

        }

        .form-group label {

            display: block;

            margin-bottom: 6px;

            font-weight: bold;

        }

        .form-group input,
        .form-group textarea,
        .form-group select {

            width: 100%;

            padding: 10px;

            border: 1px solid #ccc;

            border-radius: 5px;

            box-sizing: border-box;

        }

        .form-group textarea {

            min-height: 100px;

            resize: vertical;

        }

        .add-button {

            background-color: #64b5f6;

            color: white;

            border: none;

            padding: 10px 18px;

            border-radius: 5px;

            cursor: pointer;

            font-weight: bold;

        }

        .add-button:hover {

            background-color: #42a5f5;

        }

        .message {

            background-color: #e8f5e9;

            color: #2e7d32;

            padding: 10px;

            margin-bottom: 20px;

            border-radius: 5px;

        }

    </style>

</head>

<body>

<header>

    <div class="logo">
        East DayTrip
    </div>

    <nav>

        <a href="../index.php">Home</a>

        <a href="places.php">Places</a>

        <a href="map.php">Map</a>

        <a href="dayplanner.php">Day Planner</a>

        <a href="map.php">Map</a>

        <a href="traveltips.php">Travel Tips</a>

    </nav>

</header>

<main>

<section class="places-section">

    <h1>
        Add New Tourist Place
    </h1>

    <p class="intro">
        Add a new tourist place to East DayTrip.
    </p>

    <div class="form-container">

        <?php if (!empty($message)) { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <form method="POST">


            <div class="form-group">

                <label>
                    Tourist Place Name
                </label>

                <input
                    type="text"
                    name="name"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Category
                </label>

                <select name="category" required>

                    <option value="">
                        Select Category
                    </option>

                    <option value="Religious / Cultural">
                        Religious / Cultural
                    </option>

                    <option value="Nature / Recreation">
                        Nature / Recreation
                    </option>

                    <option value="Heritage / Scenic">
                        Heritage / Scenic
                    </option>

                    <option value="Museum / Cultural">
                        Museum / Cultural
                    </option>

                    <option value="Restaurant / Dining">
                        Restaurant / Dining
                    </option>

                    <option value="Recreational / Public Place">
                        Recreational / Public Place
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Description
                </label>

                <textarea
                    name="description"
                    required
                ></textarea>

            </div>


            <div class="form-group">

                <label>
                    Distance from Paddiruppu (km)
                </label>

                <input
                    type="number"
                    name="distance"
                    step="0.1"
                    min="0"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Estimated Travel Time (minutes)
                </label>

                <input
                    type="number"
                    name="travel_time"
                    min="0"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    placeholder="Example: Kaluwanchikudy, Sri Lanka"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Latitude
                </label>

                <input
                    type="number"
                    name="latitude"
                    step="0.00000001"
                    placeholder="Example: 7.517987"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Longitude
                </label>

                <input
                    type="number"
                    name="longitude"
                    step="0.00000001"
                    placeholder="Example: 81.806568"
                    required
                >

            </div>


            <button
                type="submit"
                class="add-button">

                Add Tourist Place

            </button>


        </form>

    </div>

</section>

</main>

</body>

</html>