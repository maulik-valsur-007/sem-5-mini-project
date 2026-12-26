<?php

session_start();

require_once "../backend/config.php";


/* =========================================================
   ADMIN AUTHENTICATION
========================================================= */

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");
    exit();

}


/* =========================================================
   VARIABLES
========================================================= */

$message = "";
$messageType = "";


/* =========================================================
   GENERATE SEATS
========================================================= */

function generateSeats($conn, $flightId, $count, $prefix, $seatClass)
{

    $seatNumber = 1;

    $columns = ['A', 'B', 'C', 'D'];


    $stmt = $conn->prepare(
        "INSERT INTO seats
        (flight_id, seat_no, seat_class, status)
        VALUES (?, ?, ?, 'Available')"
    );


    if (!$stmt) {

        throw new Exception("Seat preparation failed.");

    }


    for ($i = 0; $i < $count; $i++) {

        $rowNumber = str_pad(
            $seatNumber,
            2,
            "0",
            STR_PAD_LEFT
        );


        $column = $columns[$i % 4];


        $seatNo =
            $prefix .
            $rowNumber .
            $column;


        $stmt->bind_param(
            "iss",
            $flightId,
            $seatNo,
            $seatClass
        );


        if (!$stmt->execute()) {

            $stmt->close();

            throw new Exception(
                "Failed to create seat: " . $seatNo
            );

        }


        if (($i + 1) % 4 === 0) {

            $seatNumber++;

        }

    }


    $stmt->close();

}


/* =========================================================
   FORM SUBMISSION
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $flight_no =
        trim($_POST['flight_no'] ?? "");


    $airline =
        trim($_POST['airline'] ?? "");


    $departure =
        trim($_POST['departure'] ?? "");


    $destination =
        trim($_POST['destination'] ?? "");


    $departure_date =
        $_POST['departure_date'] ?? "";


    $departure_time =
        $_POST['departure_time'] ?? "";


    $arrival_time =
        $_POST['arrival_time'] ?? "";


    $premium_price =
        floatval($_POST['premium_price'] ?? 0);


    $business_price =
        floatval($_POST['business_price'] ?? 0);


    $economy_price =
        floatval($_POST['economy_price'] ?? 0);


    $premium_total =
        intval($_POST['premium_total'] ?? 0);


    $business_total =
        intval($_POST['business_total'] ?? 0);


    $economy_total =
        intval($_POST['economy_total'] ?? 0);


    $flight_status =
        trim($_POST['flight_status'] ?? "On Time");


    /* =====================================================
       VALIDATION
    ===================================================== */

    if (
        $flight_no === "" ||
        $airline === "" ||
        $departure === "" ||
        $destination === "" ||
        $departure_date === "" ||
        $departure_time === "" ||
        $arrival_time === ""
    ) {

        $message =
            "Please fill all required flight details.";

        $messageType = "error";


    } elseif (

        $premium_price < 0 ||
        $business_price < 0 ||
        $economy_price < 0

    ) {

        $message =
            "Price cannot be negative.";

        $messageType = "error";


    } elseif (

        $premium_total < 0 ||
        $business_total < 0 ||
        $economy_total < 0

    ) {

        $message =
            "Seat quantity cannot be negative.";

        $messageType = "error";


    } elseif (

        ($premium_total +
        $business_total +
        $economy_total) <= 0

    ) {

        $message =
            "At least one seat must be added.";

        $messageType = "error";


    } else {


        /* =================================================
           CHECK DUPLICATE FLIGHT NUMBER
        ================================================= */

        $checkStmt = $conn->prepare(
            "SELECT id
             FROM flights
             WHERE flight_no = ?
             LIMIT 1"
        );


        $checkStmt->bind_param(
            "s",
            $flight_no
        );


        $checkStmt->execute();


        $checkResult =
            $checkStmt->get_result();


        if ($checkResult->num_rows > 0) {


            $message =
                "Flight number already exists.";

            $messageType = "error";


        } else {


            /* =============================================
               TOTAL SEATS
            ============================================= */

            $total_seats =
                $premium_total +
                $business_total +
                $economy_total;


            /* =============================================
               AVAILABLE SEATS
            ============================================= */

            $premium_available =
                $premium_total;


            $business_available =
                $business_total;


            $economy_available =
                $economy_total;


            /* =============================================
               MAIN PRICE
            ============================================= */

            $price =
                $economy_price;


            /* =============================================
               MAIN CLASS
            ============================================= */

            $mainClass =
                "Economy";


            /* =============================================
               OLD SEATS FIELD
            ============================================= */

            $seats =
                $total_seats;


            /* =============================================
               TRANSACTION
            ============================================= */

            $conn->begin_transaction();


            try {


                /* =========================================
                   INSERT FLIGHT
                ========================================= */

                $stmt = $conn->prepare(

                    "INSERT INTO flights
                    (
                        flight_no,
                        airline,
                        departure,
                        destination,
                        departure_date,
                        departure_time,
                        arrival_time,
                        class,
                        price,
                        seats,
                        total_seats,
                        business_seats,
                        economy_seats,
                        available_business,
                        available_economy,
                        flight_status,
                        premium_price,
                        business_price,
                        economy_price,
                        premium_total,
                        business_total,
                        economy_total,
                        premium_available,
                        business_available,
                        economy_available
                    )
                    VALUES
                    (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?
                    )"

                );


                if (!$stmt) {

                    throw new Exception(
                        "Flight preparation failed: " .
                        $conn->error
                    );

                }


                $stmt->bind_param(

                    "ssssssssdi" .
                    "iiiii" .
                    "s" .
                    "ddd" .
                    "iiiiii",

                    $flight_no,
                    $airline,
                    $departure,
                    $destination,
                    $departure_date,
                    $departure_time,
                    $arrival_time,
                    $mainClass,

                    $price,
                    $seats,

                    $total_seats,
                    $business_total,
                    $economy_total,

                    $business_available,
                    $economy_available,

                    $flight_status,

                    $premium_price,
                    $business_price,
                    $economy_price,

                    $premium_total,
                    $business_total,
                    $economy_total,

                    $premium_available,
                    $business_available,
                    $economy_available

                );


                if (!$stmt->execute()) {

                    throw new Exception(
                        "Flight could not be added: " .
                        $stmt->error
                    );

                }


                /* =========================================
                   GET NEW FLIGHT ID
                ========================================= */

                $flightId =
                    $conn->insert_id;


                $stmt->close();


                /* =========================================
                   PREMIUM SEATS
                ========================================= */

                if ($premium_total > 0) {

                    generateSeats(
                        $conn,
                        $flightId,
                        $premium_total,
                        "P",
                        "Premium"
                    );

                }


                /* =========================================
                   BUSINESS SEATS
                ========================================= */

                if ($business_total > 0) {

                    generateSeats(
                        $conn,
                        $flightId,
                        $business_total,
                        "B",
                        "Business"
                    );

                }


                /* =========================================
                   ECONOMY SEATS
                ========================================= */

                if ($economy_total > 0) {

                    generateSeats(
                        $conn,
                        $flightId,
                        $economy_total,
                        "E",
                        "Economy"
                    );

                }


                /* =========================================
                   COMMIT
                ========================================= */

                $conn->commit();


                $message =
                    "Flight added successfully! " .
                    $total_seats .
                    " seats have been created automatically.";

                $messageType =
                    "success";


                /* =========================================
                   CLEAR FORM
                ========================================= */

                $flight_no = "";
                $airline = "";
                $departure = "";
                $destination = "";

                $departure_date = "";
                $departure_time = "";
                $arrival_time = "";

                $premium_price = "";
                $business_price = "";
                $economy_price = "";

                $premium_total = "";
                $business_total = "";
                $economy_total = "";


            } catch (Exception $e) {


                $conn->rollback();


                $message =
                    $e->getMessage();

                $messageType =
                    "error";

            }

        }


        $checkStmt->close();

    }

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

    <title>
        Add Flight | Garuda Airways Admin
    </title>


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
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <!-- Add Flight CSS -->

    <link
        rel="stylesheet"
        href="add-flight.css"
    >

</head>


<body>


<div class="flight-page">


    <!-- PAGE HEADER -->

    <div class="page-header">


        <div class="page-title">


            <div class="page-title-icon">

                <i class="fa-solid fa-plane"></i>

            </div>


            <div>

                <h1>
                    Add New Flight
                </h1>


                <p>
                    Create a flight and automatically generate its seats
                </p>

            </div>


        </div>


        <a
            href="flights.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Flights

        </a>


    </div>



    <!-- MESSAGE -->

    <?php if ($message !== ""): ?>


        <div
            class="alert
            <?php
            echo $messageType === 'success'
                ? 'alert-success'
                : 'alert-error';
            ?>"
        >


            <i
                class="fa-solid
                <?php
                echo $messageType === 'success'
                    ? 'fa-circle-check'
                    : 'fa-circle-exclamation';
                ?>"
            ></i>


            <?php
            echo htmlspecialchars($message);
            ?>


        </div>


    <?php endif; ?>



    <!-- FORM -->

    <form
        method="POST"
        class="form-card"
        autocomplete="off"
    >


        <!-- FLIGHT INFORMATION -->

        <div class="form-section">


            <div class="section-heading">

                <i class="fa-solid fa-plane"></i>

                <h2>
                    Flight Information
                </h2>

            </div>



            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Flight Number
                        <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="flight_no"
                        placeholder="Example: GA101"
                        maxlength="20"
                        value="<?php echo htmlspecialchars($flight_no ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Airline
                        <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="airline"
                        placeholder="Garuda Airways"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($airline ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Flight Status
                    </label>


                    <select name="flight_status">

                        <option value="On Time">
                            On Time
                        </option>

                        <option value="Delayed">
                            Delayed
                        </option>

                        <option value="Boarding">
                            Boarding
                        </option>

                        <option value="Cancelled">
                            Cancelled
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                    </select>

                </div>



                <div class="form-group">

                    <label>
                        Departure / From
                        <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="departure"
                        placeholder="Ahmedabad"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($departure ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Destination / To
                        <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="destination"
                        placeholder="Mumbai"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($destination ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Departure Date
                        <span>*</span>
                    </label>


                    <input
                        type="date"
                        name="departure_date"
                        value="<?php echo htmlspecialchars($departure_date ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Departure Time
                        <span>*</span>
                    </label>


                    <input
                        type="time"
                        name="departure_time"
                        value="<?php echo htmlspecialchars($departure_time ?? ''); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Arrival Time
                        <span>*</span>
                    </label>


                    <input
                        type="time"
                        name="arrival_time"
                        value="<?php echo htmlspecialchars($arrival_time ?? ''); ?>"
                        required
                    >

                </div>


            </div>

        </div>



        <!-- CLASS PRICING -->

        <div class="form-section">


            <div class="section-heading">

                <i class="fa-solid fa-indian-rupee-sign"></i>

                <h2>
                    Class Pricing
                </h2>

            </div>



            <div class="seat-grid">


                <!-- PREMIUM -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-crown"></i>

                        </div>


                        <div>

                            <h3>
                                Premium
                            </h3>

                            <p>
                                Premium class ticket price
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        name="premium_price"
                        min="0"
                        step="0.01"
                        placeholder="₹ 0.00"
                        value="<?php echo htmlspecialchars($premium_price ?? ''); ?>"
                        required
                    >


                </div>



                <!-- BUSINESS -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>


                        <div>

                            <h3>
                                Business
                            </h3>

                            <p>
                                Business class ticket price
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        name="business_price"
                        min="0"
                        step="0.01"
                        placeholder="₹ 0.00"
                        value="<?php echo htmlspecialchars($business_price ?? ''); ?>"
                        required
                    >


                </div>



                <!-- ECONOMY -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-chair"></i>

                        </div>


                        <div>

                            <h3>
                                Economy
                            </h3>

                            <p>
                                Economy class ticket price
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        name="economy_price"
                        min="0"
                        step="0.01"
                        placeholder="₹ 0.00"
                        value="<?php echo htmlspecialchars($economy_price ?? ''); ?>"
                        required
                    >


                </div>


            </div>


        </div>



        <!-- SEAT CONFIGURATION -->

        <div class="form-section">


            <div class="section-heading">

                <i class="fa-solid fa-chair"></i>

                <h2>
                    Seat Configuration
                </h2>

            </div>



            <div class="seat-grid">


                <!-- PREMIUM SEATS -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-crown"></i>

                        </div>


                        <div>

                            <h3>
                                Premium Seats
                            </h3>

                            <p>
                                Example: 12 seats
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        id="premium_total"
                        name="premium_total"
                        min="0"
                        max="500"
                        value="<?php echo htmlspecialchars($premium_total ?? ''); ?>"
                        placeholder="Enter seats"
                        oninput="calculateTotal()"
                        required
                    >


                </div>



                <!-- BUSINESS SEATS -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>


                        <div>

                            <h3>
                                Business Seats
                            </h3>

                            <p>
                                Example: 20 seats
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        id="business_total"
                        name="business_total"
                        min="0"
                        max="500"
                        value="<?php echo htmlspecialchars($business_total ?? ''); ?>"
                        placeholder="Enter seats"
                        oninput="calculateTotal()"
                        required
                    >


                </div>



                <!-- ECONOMY SEATS -->

                <div class="seat-box">


                    <div class="seat-box-header">


                        <div class="seat-box-icon">

                            <i class="fa-solid fa-chair"></i>

                        </div>


                        <div>

                            <h3>
                                Economy Seats
                            </h3>

                            <p>
                                Example: 120 seats
                            </p>

                        </div>


                    </div>


                    <input
                        type="number"
                        id="economy_total"
                        name="economy_total"
                        min="0"
                        max="500"
                        value="<?php echo htmlspecialchars($economy_total ?? ''); ?>"
                        placeholder="Enter seats"
                        oninput="calculateTotal()"
                        required
                    >


                </div>


            </div>



            <!-- SEAT SUMMARY -->

            <div class="seat-summary">


                <div class="summary-box">

                    <span>
                        Premium
                    </span>

                    <strong id="premiumPreview">
                        0
                    </strong>

                </div>


                <div class="summary-box">

                    <span>
                        Business
                    </span>

                    <strong id="businessPreview">
                        0
                    </strong>

                </div>


                <div class="summary-box">

                    <span>
                        Economy
                    </span>

                    <strong id="economyPreview">
                        0
                    </strong>

                </div>


                <div class="summary-box total-box">

                    <span>
                        Total Seats
                    </span>

                    <strong id="totalPreview">
                        0
                    </strong>

                </div>


            </div>


        </div>



        <!-- ACTIONS -->

        <div class="form-actions">


            <a
                href="flights.php"
                class="cancel-btn"
            >

                Cancel

            </a>



            <button
                type="submit"
                class="save-btn"
            >

                <i class="fa-solid fa-plane-circle-check"></i>

                Add Flight & Generate Seats

            </button>


        </div>


    </form>


</div>



<script>


/* =========================================================
   TOTAL SEAT CALCULATION
========================================================= */

function calculateTotal()
{

    let premium =
        parseInt(
            document.getElementById(
                "premium_total"
            ).value
        ) || 0;


    let business =
        parseInt(
            document.getElementById(
                "business_total"
            ).value
        ) || 0;


    let economy =
        parseInt(
            document.getElementById(
                "economy_total"
            ).value
        ) || 0;


    let total =
        premium +
        business +
        economy;


    document.getElementById(
        "premiumPreview"
    ).textContent = premium;


    document.getElementById(
        "businessPreview"
    ).textContent = business;


    document.getElementById(
        "economyPreview"
    ).textContent = economy;


    document.getElementById(
        "totalPreview"
    ).textContent = total;

}


/* PAGE LOAD */

calculateTotal();


</script>


</body>

</html>