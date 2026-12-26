<?php
session_start();
include "../backend/config.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

/* Get all flights */
$flights = $conn->query("
    SELECT id, flight_no, airline, departure, destination, departure_date
    FROM flights
    ORDER BY departure_date DESC, id DESC
");

/* Selected flight */
$selected_flight = isset($_GET['flight_id']) ? intval($_GET['flight_id']) : 0;

$seats = null;
$total_seats = 0;
$available_seats = 0;
$booked_seats = 0;

if($selected_flight > 0){

    /* Total seats */
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM seats
        WHERE flight_id = ?
    ");

    $stmt->bind_param("i", $selected_flight);
    $stmt->execute();

    $seat_count = $stmt->get_result()->fetch_assoc();

    $total_seats = $seat_count['total'];

    /* Available */
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM seats
        WHERE flight_id = ?
        AND status = 'Available'
    ");

    $stmt->bind_param("i", $selected_flight);
    $stmt->execute();

    $available_seats = $stmt->get_result()->fetch_assoc()['total'];

    /* Booked */
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM seats
        WHERE flight_id = ?
        AND status = 'Booked'
    ");

    $stmt->bind_param("i", $selected_flight);
    $stmt->execute();

    $booked_seats = $stmt->get_result()->fetch_assoc()['total'];

    /* Get seats */
    $stmt = $conn->prepare("
        SELECT id, seat_no, seat_class, status
        FROM seats
        WHERE flight_id = ?
        ORDER BY seat_class, seat_no
    ");

    $stmt->bind_param("i", $selected_flight);
    $stmt->execute();

    $seats = $stmt->get_result();
}

/* Selected flight details */
$flight_details = null;

if($selected_flight > 0){

    $stmt = $conn->prepare("
        SELECT *
        FROM flights
        WHERE id = ?
    ");

    $stmt->bind_param("i", $selected_flight);
    $stmt->execute();

    $flight_details = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Seat Management | Garuda Airways</title>

<link rel="stylesheet" href="seat-management.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-logo">

            <div class="logo-icon">
                <i class="fa-solid fa-plane"></i>
            </div>

            <div>
                <h2>Garuda</h2>
                <span>Airways</span>
            </div>

        </div>


        <nav class="sidebar-menu">

            <a href="dashboard.php">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>

            <a href="flights.php">
                <i class="fa-solid fa-plane-departure"></i>
                <span>Manage Flights</span>
            </a>

            <a href="add-flight.php">
                <i class="fa-solid fa-circle-plus"></i>
                <span>Add Flight</span>
            </a>

            <a href="bookings.php">
                <i class="fa-solid fa-ticket"></i>
                <span>Bookings</span>
            </a>

            <a href="users.php">
                <i class="fa-solid fa-users"></i>
                <span>Users</span>
            </a>

            <a href="seat-management.php" class="active">
                <i class="fa-solid fa-chair"></i>
                <span>Seat Management</span>
            </a>

            <a href="feedback.php">
                <i class="fa-solid fa-comments"></i>
                <span>Feedback</span>
            </a>

            <a href="reports.php">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Reports</span>
            </a>

        </nav>


        <div class="sidebar-bottom">

            <div class="admin-profile">

                <div class="profile-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <strong>Administrator</strong>
                    <small>
                        <?php
                        echo isset($_SESSION['admin_username'])
                        ? htmlspecialchars($_SESSION['admin_username'])
                        : 'Admin';
                        ?>
                    </small>
                </div>

            </div>


            <a href="logout.php" class="logout-btn">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <div class="top-bar">

            <div>
                <h1>Seat Management</h1>

                <p>
                    Manage and monitor flight seat availability
                </p>
            </div>

            <a href="dashboard.php" class="back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Dashboard

            </a>

        </div>


        <!-- FLIGHT SELECTOR -->

        <div class="selector-card">

            <div class="selector-title">

                <i class="fa-solid fa-plane"></i>

                <div>
                    <h2>Select Flight</h2>
                    <p>Choose a flight to view its seats</p>
                </div>

            </div>


            <form method="GET">

                <select name="flight_id" onchange="this.form.submit()">

                    <option value="">
                        -- Select Flight --
                    </option>

                    <?php

                    if($flights && $flights->num_rows > 0){

                        while($flight = $flights->fetch_assoc()){

                    ?>

                    <option
                        value="<?php echo $flight['id']; ?>"
                        <?php
                        echo ($selected_flight == $flight['id'])
                        ? 'selected'
                        : '';
                        ?>
                    >

                        <?php echo htmlspecialchars($flight['flight_no']); ?>

                        -
                        <?php echo htmlspecialchars($flight['departure']); ?>

                        →
                        <?php echo htmlspecialchars($flight['destination']); ?>

                    </option>

                    <?php
                        }
                    }
                    ?>

                </select>

            </form>

        </div>


        <?php if($selected_flight > 0 && $flight_details){ ?>


        <!-- FLIGHT INFO -->

        <div class="flight-info">

            <div class="flight-number">

                <span>Flight</span>

                <strong>
                    <?php
                    echo htmlspecialchars($flight_details['flight_no']);
                    ?>
                </strong>

            </div>

            <div>

                <span>Route</span>

                <strong>

                    <?php
                    echo htmlspecialchars($flight_details['departure']);
                    ?>

                    <i class="fa-solid fa-arrow-right"></i>

                    <?php
                    echo htmlspecialchars($flight_details['destination']);
                    ?>

                </strong>

            </div>

            <div>

                <span>Date</span>

                <strong>
                    <?php
                    echo htmlspecialchars($flight_details['departure_date']);
                    ?>
                </strong>

            </div>

        </div>


        <!-- STATISTICS -->

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon total">
                    <i class="fa-solid fa-chair"></i>
                </div>

                <div>

                    <span>Total Seats</span>

                    <strong>
                        <?php echo $total_seats; ?>
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon available">
                    <i class="fa-solid fa-check"></i>
                </div>

                <div>

                    <span>Available</span>

                    <strong>
                        <?php echo $available_seats; ?>
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon booked">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <div>

                    <span>Booked</span>

                    <strong>
                        <?php echo $booked_seats; ?>
                    </strong>

                </div>

            </div>

        </div>


        <!-- SEAT AREA -->

        <div class="seat-section">

            <div class="section-header">

                <div>

                    <h2>
                        <i class="fa-solid fa-chair"></i>
                        Seat Layout
                    </h2>

                    <p>
                        <?php echo $total_seats; ?> seats found
                    </p>

                </div>

                <div class="legend">

                    <span>
                        <i class="available-dot"></i>
                        Available
                    </span>

                    <span>
                        <i class="booked-dot"></i>
                        Booked
                    </span>

                </div>

            </div>


            <?php if($total_seats == 0){ ?>

                <div class="empty-state">

                    <i class="fa-solid fa-chair"></i>

                    <h3>No Seats Found</h3>

                    <p>
                        No seats have been generated for this flight yet.
                    </p>

                    <a href="add-flight.php" class="add-flight-btn">

                        <i class="fa-solid fa-plus"></i>

                        Add Flight

                    </a>

                </div>

            <?php }else{ ?>


                <div class="seat-table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Seat Number</th>
                                <th>Class</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while($seat = $seats->fetch_assoc()){ ?>

                            <tr>

                                <td>
                                    <?php echo $seat['id']; ?>
                                </td>

                                <td>

                                    <span class="seat-number">

                                        <i class="fa-solid fa-chair"></i>

                                        <?php
                                        echo htmlspecialchars($seat['seat_no']);
                                        ?>

                                    </span>

                                </td>

                                <td>

                                    <span class="class-badge">

                                        <?php
                                        echo htmlspecialchars($seat['seat_class']);
                                        ?>

                                    </span>

                                </td>

                                <td>

                                    <?php if($seat['status'] == 'Available'){ ?>

                                        <span class="status available-status">
                                            <i class="fa-solid fa-circle"></i>
                                            Available
                                        </span>

                                    <?php }else{ ?>

                                        <span class="status booked-status">
                                            <i class="fa-solid fa-circle"></i>
                                            <?php
                                            echo htmlspecialchars($seat['status']);
                                            ?>
                                        </span>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>


            <?php } ?>

        </div>


        <?php }else{ ?>


        <!-- NO FLIGHT SELECTED -->

        <div class="welcome-seat">

            <div class="welcome-icon">

                <i class="fa-solid fa-chair"></i>

            </div>

            <h2>Manage Flight Seats</h2>

            <p>
                Select a flight from the dropdown above
                to view its seat availability and status.
            </p>

        </div>


        <?php } ?>

    </main>

</div>

</body>
</html>