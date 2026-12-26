<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garuda Airways</title>

    <link rel="stylesheet" href="css/home.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">

<img src="assets/logo.png">

<h2>Garuda Airways</h2>

</div>

<ul>

<li><a href="home.php">Home</a></li>

<li><a href="home.php#search">Flights</a></li>

<li><a href="profile.php">Profile</a></li>

<li><a href="backend/logout.php">Logout</a></li>

</ul>

<div class="user">

<i class="fa-solid fa-user"></i>

<span>

<?php echo $_SESSION["fullname"]; ?>

</span>

</div>

</nav>

<!-- ================= HERO ================= -->

<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <h1>Fly Beyond The Sky</h1>

        <p>
            Experience luxury, comfort and world-class service with Garuda Airways.
        </p>

        <div class="hero-buttons">

            <a href="#search">
                <button class="primary-btn">Book Flight</button>
            </a>

            <a href="#">
                <button class="secondary-btn">Explore</button>
            </a>

        </div>

    </div>

</section>

<!-- ================= SEARCH ================= -->

<!-- ================= SEARCH ================= -->

<section id="search" class="search">

    <h2>Search Flights</h2>

    <form class="search-box" action="search.php" method="GET">

        <!-- Departure -->
        <div class="autocomplete-box">

            <i class="fa-solid fa-plane-departure"></i>

            <input
                type="text"
                id="departure"
                name="departure"
                placeholder="Departure City"
                autocomplete="off"
            >

            <div
                id="departureSuggestions"
                class="suggestions">
            </div>

        </div>


        <!-- Destination -->
        <div class="autocomplete-box">

            <i class="fa-solid fa-plane-arrival"></i>

            <input
                type="text"
                id="destination"
                name="destination"
                placeholder="Destination"
                autocomplete="off"
            >

            <div
                id="destinationSuggestions"
                class="suggestions">
            </div>

        </div>


        <!-- Date -->
        <input
            type="date"
            name="date"
        >


        <!-- Class -->
        <select name="class">

            <option value="">Any Class</option>

            <option value="Economy">
                Economy
            </option>

            <option value="Business">
                Business
            </option>

            <option value="First Class">
                First Class
            </option>

        </select>


        <!-- Search -->
        <button type="submit">

            <i class="fa-solid fa-plane"></i>

            Search

        </button>

    </form>

</section><!-- ================= DESTINATIONS ================= -->

<section class="destination">

    <h2>Popular Destinations</h2>

    <div class="cards">

        <div class="card">
            <img src="assets/mumbai.png" alt="Mumbai">
            <div class="card-content">
                <h3>Mumbai</h3>
                <p>The City of Dreams</p>
				<a href="search.php?destination=Mumbai">
					<button type="button">Book Now</button>
				</a>
            </div>
        </div>

        <div class="card">
            <img src="assets/delhi.png" alt="Delhi">
            <div class="card-content">
                <h3>Delhi</h3>
                <p>Capital of India</p>
				<a href="search.php?destination=Delhi">
					<button type="button">Book Now</button>
				</a>
            </div>
        </div>

        <div class="card">
            <img src="assets/dubai.png" alt="Dubai">
            <div class="card-content">
                <h3>Dubai</h3>
                <p>Luxury & Modern Skyline</p>
				<a href="search.php?destination=Dubai">
					<button type="button">Book Now</button>
				</a>
            </div>
        </div>

        <div class="card">
            <img src="assets/london.png" alt="London">
            <div class="card-content">
                <h3>London</h3>
                <p>Historic & Beautiful</p>
				<a href="search.php?destination=London">
					<button type="button">Book Now</button>
				</a>
            </div>
        </div>

    </div>

</section>

<h2>

Popular Destinations

</h2>

<div class="cards">

<div class="card">

<img src="assets/mumbai.png">

<h3>Mumbai</h3>

</div>

<div class="card">

<img src="assets/delhi.png">

<h3>Delhi</h3>

</div>

<div class="card">

<img src="assets/dubai.png">

<h3>Dubai</h3>

</div>

<div class="card">

<img src="assets/london.png">

<h3>London</h3>

</div>

</div>

</section>

<!-- ================= FOOTER ================= -->

<footer>

<p>

© 2026 Garuda Airways | All Rights Reserved

</p>

</footer>

<script src="js/home.js"></script>

</body>

</html>