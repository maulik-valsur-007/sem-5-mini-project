<?php

include "backend/config.php";

$departure   = $_GET['departure'] ?? '';
$destination = $_GET['destination'] ?? '';
$date        = $_GET['date'] ?? '';
$class       = $_GET['class'] ?? '';

$result = false;

/*
|--------------------------------------------------------------------------
| 1. Normal Flight Search
|--------------------------------------------------------------------------
| If all search details are available, search using all conditions.
*/

if ($departure !== '' && $destination !== '' && $date !== '' && $class !== '') {

    $stmt = $conn->prepare("
        SELECT *
        FROM flights
        WHERE departure = ?
        AND destination = ?
        AND departure_date = ?
        AND class = ?
        ORDER BY departure_time ASC
    ");

    $stmt->bind_param(
        "ssss",
        $departure,
        $destination,
        $date,
        $class
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();
}


/*
|--------------------------------------------------------------------------
| 2. Book Now From Popular Destinations
|--------------------------------------------------------------------------
| If only destination is received, show flights for that destination.
*/

elseif ($destination !== '') {

    $stmt = $conn->prepare("
        SELECT *
        FROM flights
        WHERE destination = ?
        ORDER BY departure_date ASC, departure_time ASC
    ");

    $stmt->bind_param(
        "s",
        $destination
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Search Results | Garuda Airways</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/search.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="search-result">

    <h2>Available Flights</h2>


    <?php if ($destination !== ''): ?>

        <p style="
            text-align:center;
            color:#ffffff;
            margin-bottom:25px;
        ">
            Flights to
            <strong style="color:#ffd700;">
                <?php echo htmlspecialchars($destination); ?>
            </strong>
        </p>

    <?php endif; ?>


    <?php

    if ($result && $result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

    ?>

        <div class="flight-card">

            <div class="flight-header">

                <h3>
                    <i class="fa-solid fa-plane"></i>

                    <?php
                    echo htmlspecialchars($row['airline']);
                    ?>

                </h3>

                <span class="price">

                    ₹<?php
                    echo number_format($row['price']);
                    ?>

                </span>

            </div>


            <div class="flight-details">

                <p>
                    <strong>Flight No:</strong>
                    <?php
                    echo htmlspecialchars($row['flight_no']);
                    ?>
                </p>


                <p>
                    <strong>From:</strong>
                    <?php
                    echo htmlspecialchars($row['departure']);
                    ?>
                </p>


                <p>
                    <strong>To:</strong>
                    <?php
                    echo htmlspecialchars($row['destination']);
                    ?>
                </p>


                <p>
                    <strong>Date:</strong>

                    <?php

                    if (!empty($row['departure_date'])) {

                        echo date(
                            "d M Y",
                            strtotime($row['departure_date'])
                        );

                    }

                    ?>

                </p>


                <p>
                    <strong>Departure:</strong>

                    <?php

                    if (!empty($row['departure_time'])) {

                        echo date(
                            "h:i A",
                            strtotime($row['departure_time'])
                        );

                    }

                    ?>

                </p>


                <p>
                    <strong>Arrival:</strong>

                    <?php

                    if (!empty($row['arrival_time'])) {

                        echo date(
                            "h:i A",
                            strtotime($row['arrival_time'])
                        );

                    }

                    ?>

                </p>


                <p>
                    <strong>Class:</strong>

                    <?php
                    echo htmlspecialchars($row['class']);
                    ?>

                </p>


                <p>
                    <strong>Available Seats:</strong>

                    <?php
                    echo htmlspecialchars($row['seats']);
                    ?>

                </p>

            </div>


            <a href="booking.php?flight_id=<?php echo $row['id']; ?>">

                <button
                    type="button"
                    class="book-btn">

                    <i class="fa-solid fa-ticket"></i>

                    Book Now

                </button>

            </a>

        </div>


    <?php

        }

    } else {

    ?>

        <h3 class="no-flight">
            ✈️ No Flights Found
        </h3>

    <?php

    }

    ?>

</div>

</body>

</html>