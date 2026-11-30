<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>East DayTrip</title>

    <link rel="stylesheet"
          href="css/style.css">

    <style>

        /* ==============================
           HOME PAGE
           ============================== */

        body {
            margin: 0;
            min-height: 100vh;
        }


        /* ==============================
           HEADER
           ============================== */

        header {
            width: 100%;
            box-sizing: border-box;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 18px 50px;
        }


        .logo {
            font-size: 24px;
            font-weight: bold;
            white-space: nowrap;
        }


        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }


        nav a {
            text-decoration: none;
            white-space: nowrap;
        }


        /* ==============================
           ADMIN LOGIN BUTTON
           ============================== */

        nav a.admin-login-btn {
            background-color: #8e44ad !important;
            color: #ffffff !important;

            padding: 10px 16px;

            border-radius: 6px;

            text-decoration: none;

            font-weight: bold;

            display: inline-block;
        }


        nav a.admin-login-btn:hover {
            background-color: #732d91 !important;
            color: #ffffff !important;
        }


        /* ==============================
           HERO SECTION
           ============================== */

        main {
            width: 100%;
        }


        .hero {
            min-height: calc(100vh - 80px);

            display: flex;
            flex-direction: column;

            justify-content: center;
            align-items: center;

            text-align: center;

            padding: 40px 20px;
            box-sizing: border-box;
        }


        .hero h1 {
            margin: 0 0 20px 0;

            font-size: 48px;
        }


        .hero p {
            max-width: 700px;

            margin: 0 auto 30px auto;

            font-size: 18px;

            line-height: 1.7;
        }


        /* ==============================
           EXPLORE BUTTON
           ============================== */

        .hero .button {
            display: inline-block;

            padding: 12px 24px;

            text-decoration: none;

            border-radius: 6px;

            font-weight: bold;
        }


        /* ==============================
           MOBILE
           ============================== */

        @media (max-width: 768px) {

            header {
                flex-direction: column;

                gap: 15px;

                padding: 18px 20px;
            }


            nav {
                flex-wrap: wrap;

                justify-content: center;

                gap: 12px 18px;
            }


            .hero {
                min-height: calc(100vh - 150px);
            }


            .hero h1 {
                font-size: 36px;
            }


            .hero p {
                font-size: 16px;
            }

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

        <a href="index.php">
            Home
        </a>

        <a href="pages/places.php">
            Places
        </a>

        <a href="pages/map.php">
            Map
        </a>

        <a href="pages/dayplanner.php">
            Day Planner
        </a>

        <a href="pages/traveltips.php">
            Travel Tips
        </a>

        <a href="pages/admin_login.php"
           class="admin-login-btn">
            Admin Login
        </a>

    </nav>

</header>


<!-- ==============================
     MAIN HOME CONTENT
     ============================== -->

<main>

    <section class="hero">

        <h1>
            Explore East DayTrip
        </h1>


        <p>
            Discover beautiful tourist places and create
            your perfect one-day trip for places within a
            25 km radius of Kaluwanchikudy.
        </p>


        <a href="pages/places.php"
           class="button">

            Explore Places

        </a>


        <p>
            “Discover the Hidden Beauty Around Kaluwanchikudy in One Day.”
        </p>


    </section>

</main>


</body>

</html>