<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Navjivan Udaan NGO</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            width: 100%;
            background: #3f86b8;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1280px;
            min-height: 70px;
            margin: auto;
            padding: 0 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .root-logo-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
        }

        .root-logo-image {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex: 0 0 52px;
            background: #f7fff8;
            border: 2px solid rgba(255, 255, 255, 0.75);
            border-radius: 50%;
            padding: 4px;
            box-sizing: border-box;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #d9f5ff;
        }

        /* Mobile */
        @media (max-width: 900px) {

            .nav-container {
                flex-direction: column;
                padding: 18px 15px;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

        }
    </style>

</head>

<body>

    <!-- =========================
         NAVBAR
    ========================= -->

    <nav class="navbar">

        <div class="nav-container">

            <div class="logo">
                <a href="index.php" class="root-logo-link">
                    <img src="image/navjivan_logo.png" alt="Navjivan Udaan Logo" class="root-logo-image">
                    <span>Navjivan Udaan</span>
                </a>
            </div>

            <div class="nav-links">

                <a href="index.php">Home</a>

                <a href="about.php">About Us</a>

                <a href="services.php">Services</a>

                <a href="events.php">Events</a>

                <a href="gallery.php">Gallery</a>

                <a href="donate_blood.php">Donate Blood</a>

                <a href="volunteer.php">Volunteer</a>

                <a href="contact.php">Contact</a>

                <a href="search_donor.php">Search Donor</a>

                <a href="login.php">Login</a>

            </div>

        </div>

    </nav>


    <!-- PAGE CONTENT -->

    <div class="container">