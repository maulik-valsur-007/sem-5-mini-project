<?php
session_start();
include "../backend/config.php";

/* =========================================
   ADMIN AUTHENTICATION
========================================= */

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


/* =========================================
   DASHBOARD STATISTICS
========================================= */

// Total Users
$userResult = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $userResult ? $userResult->fetch_assoc()['total'] : 0;


// Total Flights
$flightResult = $conn->query("SELECT COUNT(*) AS total FROM flights");
$totalFlights = $flightResult ? $flightResult->fetch_assoc()['total'] : 0;


// Total Bookings
$bookingResult = $conn->query("SELECT COUNT(*) AS total FROM bookings");
$totalBookings = $bookingResult ? $bookingResult->fetch_assoc()['total'] : 0;


// Available Seats
$seatResult = $conn->query(
    "SELECT COUNT(*) AS total FROM seats WHERE status = 'Available'"
);

$availableSeats = $seatResult
    ? $seatResult->fetch_assoc()['total']
    : 0;


// Admin name
$adminName = "Admin";

if (isset($_SESSION['admin_name']) && $_SESSION['admin_name'] !== "") {
    $adminName = $_SESSION['admin_name'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard | Garuda Airways</title>


    <!-- Google Font -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <!-- ONLY DASHBOARD CSS -->

    <link
        rel="stylesheet"
        href="dashboard.css"
    >

</head>


<body>


<div class="admin-layout">


    <!-- =========================================
         SIDEBAR
    ========================================== -->

    <aside class="sidebar">


        <!-- LOGO -->

        <div class="logo-section">

            <div class="logo-icon">

                <i class="fa-solid fa-plane"></i>

            </div>

            <div class="logo-text">

                <h2>GARUDA</h2>

                <span>AIRWAYS</span>

            </div>

        </div>


        <!-- MENU -->

        <div class="menu-title">
            MAIN MENU
        </div>


        <nav class="sidebar-menu">


            <a
                href="dashboard.php"
                class="menu-item active"
            >

                <i class="fa-solid fa-gauge-high"></i>

                <span>Dashboard</span>

            </a>


            <a
                href="flights.php"
                class="menu-item"
            >

                <i class="fa-solid fa-plane-departure"></i>

                <span>Manage Flights</span>

            </a>


            <a
                href="add-flight.php"
                class="menu-item"
            >

                <i class="fa-solid fa-circle-plus"></i>

                <span>Add Flight</span>

            </a>


            <a
                href="bookings.php"
                class="menu-item"
            >

                <i class="fa-solid fa-ticket"></i>

                <span>Bookings</span>

            </a>


            <a
                href="users.php"
                class="menu-item"
            >

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>


            <a
                href="seat-management.php"
                class="menu-item"
            >

                <i class="fa-solid fa-chair"></i>

                <span>Seat Management</span>

            </a>
			

        </nav>


        <!-- SYSTEM -->

        <div class="menu-title system-title">
            SYSTEM
        </div>


        <nav class="sidebar-menu">


            <a
                href="feedback.php"
                class="menu-item"
            >

                <i class="fa-solid fa-comments"></i>

                <span>Feedback</span>

            </a>


            <a
                href="reports.php"
                class="menu-item"
            >

                <i class="fa-solid fa-chart-column"></i>

                <span>Reports</span>

            </a>
			<!--logout-->

				<a href="logout.php" class="logout-btn">
					<i class="fa-solid fa-right-from-bracket"></i>
						<span>Logout</span>
				</a>



        </nav>


        <!-- ADMIN PROFILE -->

        <div class="sidebar-bottom">


            <div class="admin-profile">

                <div class="admin-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <strong>
                        <?php echo htmlspecialchars($adminName); ?>
                    </strong>

                    <small>
                        System Manager
                    </small>

                </div>

            </div>


        </div>


    </aside>



    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <main class="main-content">


        <!-- TOP HEADER -->

        <header class="top-header">


            <div class="header-title">

                <span>
                    GARUDA AIRWAYS
                </span>

                <h1>
                    Admin Dashboard
                </h1>

            </div>


            <div class="header-right">


                <button class="notification-btn">

                    <i class="fa-regular fa-bell"></i>

                </button>


                <div class="header-admin">

                    <div class="header-avatar">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo htmlspecialchars($adminName); ?>
                        </strong>

                        <small>
                            Administrator
                        </small>

                    </div>

                </div>


            </div>


        </header>



        <!-- =========================================
             WELCOME BANNER
        ========================================== -->

        <section class="welcome-banner">


            <div class="welcome-content">

                <span class="banner-label">
                    CONTROL CENTER
                </span>


                <h2>
                    Welcome back, <?php echo htmlspecialchars($adminName); ?>
                    <span>👋</span>
                </h2>


                <p>
                    Manage your Garuda Airways reservation system from one place.
                </p>

            </div>


            <div class="banner-plane">

                <i class="fa-solid fa-plane"></i>

            </div>


        </section>



        <!-- =========================================
             STATISTICS
        ========================================== -->

        <section class="stats-grid">


            <!-- USERS -->

            <div class="stat-card">

                <div class="stat-icon users-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div class="stat-info">

                    <span>Total Users</span>

                    <strong>
                        <?php echo $totalUsers; ?>
                    </strong>

                    <small>
                        <i class="fa-solid fa-user-check"></i>
                        Registered users
                    </small>

                </div>

            </div>


            <!-- FLIGHTS -->

            <div class="stat-card">

                <div class="stat-icon flights-icon">

                    <i class="fa-solid fa-plane"></i>

                </div>

                <div class="stat-info">

                    <span>Total Flights</span>

                    <strong>
                        <?php echo $totalFlights; ?>
                    </strong>

                    <small>
                        <i class="fa-solid fa-plane-departure"></i>
                        Available flights
                    </small>

                </div>

            </div>


            <!-- BOOKINGS -->

            <div class="stat-card">

                <div class="stat-icon bookings-icon">

                    <i class="fa-solid fa-ticket"></i>

                </div>

                <div class="stat-info">

                    <span>Total Bookings</span>

                    <strong>
                        <?php echo $totalBookings; ?>
                    </strong>

                    <small>
                        <i class="fa-solid fa-calendar-check"></i>
                        Total reservations
                    </small>

                </div>

            </div>


            <!-- SEATS -->

            <div class="stat-card">

                <div class="stat-icon seats-icon">

                    <i class="fa-solid fa-chair"></i>

                </div>

                <div class="stat-info">

                    <span>Available Seats</span>

                    <strong>
                        <?php echo $availableSeats; ?>
                    </strong>

                    <small>
                        <i class="fa-solid fa-chair"></i>
                        Seats available
                    </small>

                </div>

            </div>


        </section>



        <!-- =========================================
             QUICK MANAGEMENT
        ========================================== -->

        <section class="quick-section">


            <div class="section-heading">

                <div>

                    <span>
                        CONTROL CENTER
                    </span>

                    <h2>
                        Quick Management
                    </h2>

                </div>


                <p>
                    Manage your reservation system
                </p>

            </div>



            <div class="quick-grid">


                <!-- MANAGE FLIGHTS -->

                <a
                    href="flights.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-plane-departure"></i>

                    </div>

                    <div>

                        <h3>
                            Manage Flights
                        </h3>

                        <p>
                            Add, edit and remove flights
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>



                <!-- BOOKINGS -->

                <a
                    href="bookings.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-ticket"></i>

                    </div>

                    <div>

                        <h3>
                            Manage Bookings
                        </h3>

                        <p>
                            View passenger reservations
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>



                <!-- USERS -->

                <a
                    href="users.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div>

                        <h3>
                            Manage Users
                        </h3>

                        <p>
                            View registered users
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>



                <!-- SEAT MANAGEMENT -->

                <a
                    href="seat-management.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-chair"></i>

                    </div>

                    <div>

                        <h3>
                            Seat Management
                        </h3>

                        <p>
                            Manage flight seats
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>
				
				

                <!-- FEEDBACK -->

                <a
                    href="feedback.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-comments"></i>

                    </div>

                    <div>

                        <h3>
                            User Feedback
                        </h3>

                        <p>
                            View passenger feedback
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>



                <!-- REPORTS -->

                <a
                    href="reports.php"
                    class="quick-card"
                >

                    <div class="quick-icon">

                        <i class="fa-solid fa-chart-column"></i>

                    </div>

                    <div>

                        <h3>
                            Reports
                        </h3>

                        <p>
                            View system reports
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right quick-arrow"></i>

                </a>
				


            </div>


        </section>


    </main>


</div>


</body>

</html>