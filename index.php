<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>East DayTrip</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        /* GENERAL */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }


        /* HEADER */

        header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 7%;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
        }

        .header-tagline {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 10px 18px;
            border-radius: 25px;
        }


        /* HERO SECTION */

        .hero {
            min-height: 65vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
        }

        .welcome-text {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 52px;
            margin: 0 0 20px;
        }

        .hero p {
            max-width: 750px;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .button {
            display: inline-block;
            padding: 15px 32px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            transition: 0.3s;
        }

        .button:hover {
            transform: translateY(-3px);
        }

        .tagline {
            margin-top: 30px;
            font-size: 15px;
            font-style: italic;
        }


        /* FEATURES SECTION */

        .features-section {
            padding: 40px 7% 60px;
            text-align: center;
        }

        .features-section h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .features-intro {
            font-size: 16px;
            margin-bottom: 35px;
        }

        .features {
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 25px;
            flex-wrap: wrap;
        }

        .feature-card {
            width: 230px;
            padding: 25px 20px;
            border-radius: 12px;
            background-color: #f5f8f5;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .feature-card h3 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 14px;
            line-height: 1.7;
        }

        .feature-link {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }


        /* FOOTER */

        footer {
            text-align: center;
            padding: 22px;
            font-size: 14px;
            margin-top: 20px;
        }


        /* RESPONSIVE DESIGN */

        @media (max-width: 768px) {

            header {
                padding: 18px 20px;
                flex-direction: column;
                gap: 12px;
            }

            .logo {
                font-size: 24px;
            }

            .header-tagline {
                font-size: 12px;
            }

            .hero {
                min-height: 55vh;
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }

            .features-section {
                padding: 30px 20px;
            }

            .features-section h2 {
                font-size: 25px;
            }

            .features {
                gap: 18px;
            }

            .feature-card {
                width: 100%;
                max-width: 320px;
            }

        }

    </style>

</head>


<body>


    <!-- HEADER -->

    <header>

        <div class="logo">
            East DayTrip
        </div>

        <div class="header-tagline">
            LOCAL TRAVEL GUIDE
        </div>

    </header>



    <!-- HERO SECTION -->

    <main>

        <section class="hero">

            <div class="welcome-text">
                WELCOME TO EAST DAYTRIP
            </div>

            <h1>
                Explore East DayTrip
            </h1>

            <p>
                Discover beautiful tourist places and create
                your perfect one-day trip for places within a
                25 km radius of Kaluwanchikudy.
            </p>

            <a href="pages/places.php" class="button">
                Explore Places
            </a>

            <div class="tagline">
                Discover the Hidden Beauty Around
                Kaluwanchikudy in One Day.
            </div>

        </section>



        <!-- FOUR FEATURES SECTION -->

        <section class="features-section">

            <h2>
                Explore Our Features
            </h2>

            <p class="features-intro">
                Everything you need to plan your one-day trip.
            </p>


            <div class="features">


                <!-- CARD 1: DISCOVER PLACES -->

                <div class="feature-card">

                    <div class="feature-icon">
                        📍
                    </div>

                    <h3>
                        Discover Places
                    </h3>

                    <p>
                        Explore beautiful local tourist attractions
                        around Kaluwanchikudy.
                    </p>

                </div>



                <!-- CARD 2: EXPLORE THE MAP -->

                <div class="feature-card">

                    <div class="feature-icon">
                        🗺️
                    </div>

                    <h3>
                        Explore the Map
                    </h3>

                    <p>
                        View tourist places and their locations
                        on the interactive map.
                    </p>

                </div>



                <!-- CARD 3: PLAN YOUR DAY -->

                <div class="feature-card">

                    <div class="feature-icon">
                        📅
                    </div>

                    <h3>
                        Plan Your Day
                    </h3>

                    <p>
                        Create your own one-day tourist visit plan
                        with selected places.
                    </p>

                </div>



                <!-- CARD 4: TRAVEL TIPS -->

                <div class="feature-card">

                    <div class="feature-icon">
                        💡
                    </div>

                    <h3>
                        Travel Tips
                    </h3>

                    <p>
                        Get useful travel tips and safety guidelines
                        for a better travel experience.
                    </p>

                   

                </div>


            </div>

        </section>
        


    </main>



    <!-- FOOTER -->

    <footer>

        © 2026 East DayTrip.
        Discover Local Beauty.

    </footer>


</body>

</html>