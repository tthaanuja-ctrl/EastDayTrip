<?php

session_start();


// Already logged in
if (isset($_SESSION['admin_logged_in']) &&
    $_SESSION['admin_logged_in'] === true) {

    header("Location: admin.php");
    exit();

}


// Admin username and password
$admin_username = "admin";
$admin_password = "123";


$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";


    if (
        $username === $admin_username &&
        $password === $admin_password
    ) {

        $_SESSION['admin_logged_in'] = true;

        header("Location: admin.php");
        exit();

    } else {

        $error = "Invalid username or password.";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login - East DayTrip</title>

    <link rel="stylesheet"
          href="../css/style.css">

    <style>

        .login-container {

            max-width: 400px;

            margin: 60px auto;

            padding: 30px;

            background: white;

            border-radius: 10px;

            box-shadow: 0 2px 10px rgba(0,0,0,0.15);

        }

        .login-container h1 {

            text-align: center;

            margin-bottom: 25px;

        }

        .login-container label {

            display: block;

            margin-bottom: 6px;

            font-weight: bold;

        }

        .login-container input {

            width: 100%;

            padding: 12px;

            margin-bottom: 18px;

            box-sizing: border-box;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 16px;

        }

        .login-container button {

            width: 100%;

            padding: 12px;

            border: none;

            border-radius: 6px;

            cursor: pointer;

            font-size: 16px;

        }

        .error {

            color: red;

            text-align: center;

            margin-bottom: 15px;

        }

        .back-home {

            display: block;

            text-align: center;

            margin-top: 15px;

        }

    </style>

</head>


<body>


<header>

    <div class="logo">
        East DayTrip
    </div>

</header>


<main>

    <div class="login-container">

        <h1>Admin Login</h1>


        <?php if ($error !== "") { ?>

            <div class="error">

                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php } ?>


        <form method="POST"
              action="">


            <label for="username">
                Username
            </label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
                required
            >


            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                required
            >


            <button type="submit"
                    class="button">

                Login

            </button>


        </form>


        <a href="../index.php"
           class="back-home">

            ← Back to Home

        </a>

    </div>

</main>


</body>

</html>