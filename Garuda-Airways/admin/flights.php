<?php
session_start();
include "../backend/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM flights ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Flights | Garuda Airways</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <!-- ONLY FLIGHTS CSS -->
    <link rel="stylesheet" href="flights.css">

</head>

<body>

<div class="flights-page">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <div class="page-title">

            <div class="title-icon">
                <i class="fa-solid fa-plane"></i>
            </div>

            <div>
                <h1>Manage Flights</h1>

                <p>
                    View and manage all Garuda Airways flights
                </p>
            </div>

        </div>

        <a href="add-flight.php" class="add-flight-btn">

            <i class="fa-solid fa-plus"></i>

            Add New Flight

        </a>

    </div>


    <!-- FLIGHTS CARD -->

    <div class="flights-card">

        <div class="card-header">

            <div>

                <h2>All Flights</h2>

                <p>Manage your scheduled flights</p>

            </div>


            <div class="flight-count">

                <i class="fa-solid fa-plane-departure"></i>

                <?php echo $result->num_rows; ?> Flights

            </div>

        </div>


        <!-- TABLE -->

        <div class="table-wrapper">

            <table class="flight-table">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Airline</th>

                        <th>Flight No</th>

                        <th>Route</th>

                        <th>Date</th>

                        <th>Price</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <!-- ID -->

                            <td class="flight-id">

                                #<?php echo htmlspecialchars($row['id']); ?>

                            </td>


                            <!-- AIRLINE -->

                            <td>

                                <div class="airline-cell">

                                    <div class="airline-icon">

                                        <i class="fa-solid fa-plane"></i>

                                    </div>

                                    <span>
                                        <?php echo htmlspecialchars($row['airline']); ?>
                                    </span>

                                </div>

                            </td>


                            <!-- FLIGHT NUMBER -->

                            <td>

                                <span class="flight-number">

                                    <?php echo htmlspecialchars($row['flight_no']); ?>

                                </span>

                            </td>


                            <!-- ROUTE -->

                            <td>

                                <div class="route">

                                    <strong>
                                        <?php echo htmlspecialchars($row['departure']); ?>
                                    </strong>

                                    <i class="fa-solid fa-arrow-right"></i>

                                    <strong>
                                        <?php echo htmlspecialchars($row['destination']); ?>
                                    </strong>

                                </div>

                            </td>


                            <!-- DATE -->

                            <td>

                                <div class="date-cell">

                                    <i class="fa-regular fa-calendar"></i>

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($row['departure_date'])
                                    );
                                    ?>

                                </div>

                            </td>


                            <!-- PRICE -->

                            <td>

                                <strong class="price">

                                    ₹<?php echo number_format($row['price']); ?>

                                </strong>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php
                                $status = $row['flight_status'] ?? 'On Time';
                                ?>

                                <span class="status status-<?php echo strtolower(str_replace(' ', '-', $status)); ?>">

                                    <span class="status-dot"></span>

                                    <?php echo htmlspecialchars($status); ?>

                                </span>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <div class="actions">

                                    <a
                                        href="edit-flight.php?id=<?php echo $row['id']; ?>"
                                        class="edit-btn"
                                        title="Edit Flight"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <a
                                        href="delete-flight.php?id=<?php echo $row['id']; ?>"
                                        class="delete-btn"
                                        title="Delete Flight"
                                        onclick="return confirm('Are you sure you want to delete this flight?');"
                                    >

                                        <i class="fa-solid fa-trash"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8" class="no-flights">

                            <i class="fa-solid fa-plane-slash"></i>

                            <h3>No Flights Found</h3>

                            <p>Add your first flight to get started.</p>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- BACK BUTTON -->

    <a href="dashboard.php" class="back-btn">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Dashboard

    </a>

</div>

</body>

</html>