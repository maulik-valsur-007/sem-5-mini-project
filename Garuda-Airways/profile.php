<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.html");
    exit();
}

include "backend/config.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE id = '$user_id'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $user = $result->fetch_assoc();

} else {

    echo "User not found.";
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Profile | Garuda Airways</title>

    <link rel="stylesheet" href="css/profile.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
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

        <li>
            <a href="home.php">Home</a>
        </li>

        <li>
            <a href="home.php#search">Flights</a>
        </li>

        <li>
            <a href="profile.php" class="active">Profile</a>
        </li>

        <li>
            <a href="backend/logout.php">Logout</a>
        </li>

    </ul>

    <div class="user">

        <i class="fa-solid fa-user"></i>

        <span>
            <?php echo htmlspecialchars($user['fullname']); ?>
        </span>

    </div>

</nav>


<!-- ================= PROFILE ================= -->

<section class="profile-section">

    <div class="profile-card">

        <div class="profile-icon">

            <i class="fa-solid fa-user"></i>

        </div>

        <h1>My Profile</h1>

        <p class="welcome">
            Welcome to Garuda Airways
        </p>


        <div class="profile-details">

            <div class="detail">

                <i class="fa-solid fa-user"></i>

                <div>

                    <span>Full Name</span>

                    <strong>
                        <?php echo htmlspecialchars($user['fullname']); ?>
                    </strong>

                </div>

            </div>


            <div class="detail">

                <i class="fa-solid fa-envelope"></i>

                <div>

                    <span>Email Address</span>

                    <strong>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </strong>

                </div>

            </div>


            <div class="detail">

                <i class="fa-solid fa-id-card"></i>

                <div>

                    <span>User ID</span>

                    <strong>
                        <?php echo htmlspecialchars($user['id']); ?>
                    </strong>

                </div>

            </div>

        </div>


        <a href="home.php" class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Home

        </a>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <p>
        © 2026 Garuda Airways | All Rights Reserved
    </p>

</footer>

</body>

</html>