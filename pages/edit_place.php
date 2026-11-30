<?php

require_once "../db.php";


// ==========================================
// GET PLACE ID
// ==========================================

if (!isset($_GET["id"])) {
    die("Place ID is missing.");
}

$id = (int) $_GET["id"];


// ==========================================
// UPDATE PLACE
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $category = $_POST["category"];
    $description = $_POST["description"];
    $distance = $_POST["distance"];
    $travel_time = $_POST["travel_time"];
    $location = $_POST["location"];
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];


    $sql = "UPDATE places SET
            name = ?,
            category = ?,
            description = ?,
            distance = ?,
            travel_time = ?,
            location = ?,
            latitude = ?,
            longitude = ?
            WHERE id = ?";


    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database error: " . $conn->error);
    }


    $stmt->bind_param(
        "sssdisddi",
        $name,
        $category,
        $description,
        $distance,
        $travel_time,
        $location,
        $latitude,
        $longitude,
        $id
    );


    if ($stmt->execute()) {

        header("Location: admin.php?updated=1");
        exit;

    } else {

        die("Error updating place: " . $stmt->error);

    }

}


// ==========================================
// GET CURRENT PLACE DETAILS
// ==========================================

$sql = "SELECT * FROM places WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {
    die("Place not found.");
}


$place = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Place - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">

    <style>

        .edit-form {

            max-width: 700px;

            margin: 30px auto;

            padding: 25px;

            background: white;

            border-radius: 10px;

            box-shadow: 0 2px 8px rgba(0,0,0,0.1);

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
        .form-group textarea {

            width: 100%;

            padding: 10px;

            border: 1px solid #ccc;

            border-radius: 5px;

            box-sizing: border-box;

        }


        .form-group textarea {

            resize: vertical;

        }


        .button {

            display: inline-block;

            padding: 10px 16px;

            margin-right: 8px;

            border: none;

            border-radius: 5px;

            text-decoration: none;

            cursor: pointer;

        }


        .update-button {

            background-color: #4caf50;

            color: white;

        }


        .cancel-button {

            background-color: #9e9e9e;

            color: white;

        }


        .update-button:hover {

            background-color: #388e3c;

        }


        .cancel-button:hover {

            background-color: #757575;

        }

    </style>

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

    </nav>

</header>


<main>

<section class="places-section">


    <h1>
        Edit Tourist Place
    </h1>


    <p class="intro">
        Update the information of this tourist place.
    </p>


    <form
        method="POST"
        action="edit_place.php?id=<?php echo $id; ?>"
        class="edit-form"
    >


        <!-- PLACE NAME -->

        <div class="form-group">

            <label>
                Place Name
            </label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($place['name']); ?>"
                required
            >

        </div>


        <!-- CATEGORY -->

        <div class="form-group">

            <label>
                Category
            </label>

            <input
                type="text"
                name="category"
                value="<?php echo htmlspecialchars($place['category']); ?>"
                required
            >

        </div>


        <!-- DESCRIPTION -->

        <div class="form-group">

            <label>
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                required
            ><?php echo htmlspecialchars($place['description']); ?></textarea>

        </div>


        <!-- DISTANCE -->

        <div class="form-group">

            <label>
                Distance (km)
            </label>

            <input
                type="number"
                name="distance"
                step="0.01"
                value="<?php echo htmlspecialchars($place['distance']); ?>"
                required
            >

        </div>


        <!-- TRAVEL TIME -->

        <div class="form-group">

            <label>
                Estimated Travel Time (minutes)
            </label>

            <input
                type="number"
                name="travel_time"
                value="<?php echo htmlspecialchars($place['travel_time']); ?>"
                required
            >

        </div>


        <!-- LOCATION -->

        <div class="form-group">

            <label>
                Location
            </label>

            <input
                type="text"
                name="location"
                value="<?php echo htmlspecialchars($place['location']); ?>"
                required
            >

        </div>


        <!-- LATITUDE -->

        <div class="form-group">

            <label>
                Latitude
            </label>

            <input
                type="text"
                name="latitude"
                value="<?php echo htmlspecialchars($place['latitude']); ?>"
                required
            >

        </div>


        <!-- LONGITUDE -->

        <div class="form-group">

            <label>
                Longitude
            </label>

            <input
                type="text"
                name="longitude"
                value="<?php echo htmlspecialchars($place['longitude']); ?>"
                required
            >

        </div>


        <!-- BUTTONS -->

        <button
            type="submit"
            class="button update-button"
        >
            Update Tourist Place
        </button>


        <a
            href="admin.php"
            class="button cancel-button"
        >
            Cancel
        </a>


    </form>


</section>

</main>


</body>

</html>