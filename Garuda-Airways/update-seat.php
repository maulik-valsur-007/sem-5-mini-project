<?php
session_start();
include "backend/config.php";

/* -------------------------------------------------
   CHECK REQUEST
------------------------------------------------- */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

if (
    !isset($_POST['booking_id']) ||
    !isset($_POST['selected_seats']) ||
    !isset($_POST['passenger_data'])
) {
    die("Required booking information missing.");
}

$booking_id = (int)$_POST['booking_id'];
$selected_seats = trim($_POST['selected_seats']);
$passenger_data = json_decode($_POST['passenger_data'], true);

if (
    $booking_id <= 0 ||
    empty($selected_seats) ||
    !is_array($passenger_data)
) {
    die("Invalid booking information.");
}


/* -------------------------------------------------
   GET SELECTED SEATS
------------------------------------------------- */

$seats = array_filter(
    array_map('trim', explode(',', $selected_seats))
);

$seats = array_values(array_unique($seats));

if (count($seats) === 0) {
    die("Please select at least one seat.");
}

if (count($seats) !== count($passenger_data)) {
    die("Seat and passenger information mismatch.");
}


/* -------------------------------------------------
   GET ORIGINAL BOOKING + FLIGHT
------------------------------------------------- */

$stmt = $conn->prepare("
    SELECT
        bookings.*,
        flights.id AS flight_id,
        flights.price,
        flights.premium_price,
        flights.business_price,
        flights.economy_price
    FROM bookings
    INNER JOIN flights
        ON bookings.flight_id = flights.id
    WHERE bookings.id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $booking_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Booking Not Found");
}

$originalBooking = $result->fetch_assoc();

$flight_id = (int)$originalBooking['flight_id'];
$user_id = (int)$originalBooking['user_id'];


/* -------------------------------------------------
   CHECK ALL SEATS
------------------------------------------------- */

$checkSeat = $conn->prepare("
    SELECT seat_no, seat_class, status
    FROM seats
    WHERE flight_id = ?
      AND seat_no = ?
    LIMIT 1
");

if (!$checkSeat) {
    die("Seat database error: " . $conn->error);
}


/* -------------------------------------------------
   PREPARE INSERT
------------------------------------------------- */

$insertBooking = $conn->prepare("
    INSERT INTO bookings
    (
        user_id,
        flight_id,
        passenger_name,
        age,
        gender,
        mobile,
        email,
        nationality,
        seat_no,
        seat_class,
        no_of_seats,
        discount,
        total_amount,
        payment_status
    )
    VALUES
    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
");

if (!$insertBooking) {
    die("Booking database error: " . $conn->error);
}


/* -------------------------------------------------
   TRANSACTION
------------------------------------------------- */

$conn->begin_transaction();

try {

    $bookingRows = [];

    $totalBeforeDiscount = 0;

    $seatCount = count($seats);

    /*
       3 OR MORE SEATS = 10% DISCOUNT
    */
    $discountPercent = ($seatCount >= 3) ? 10 : 0;


    /* -------------------------------------------------
       PROCESS PASSENGERS
    ------------------------------------------------- */

    foreach ($passenger_data as $index => $passenger) {

        if (!isset($passenger['seat'])) {
            throw new Exception(
                "Seat information missing for Passenger " .
                ($index + 1)
            );
        }

        $seatNo = trim($passenger['seat']);

        if (!in_array($seatNo, $seats, true)) {
            throw new Exception(
                "Invalid seat selected: " . $seatNo
            );
        }


        /* Passenger details */

        $name = trim($passenger['name'] ?? '');
        $age = (int)($passenger['age'] ?? 0);
        $gender = trim($passenger['gender'] ?? '');
        $mobile = trim($passenger['mobile'] ?? '');
        $email = trim($passenger['email'] ?? '');
        $nationality = trim($passenger['nationality'] ?? '');


        if (
            $name === '' ||
            $age <= 0 ||
            $gender === '' ||
            $mobile === '' ||
            $email === '' ||
            $nationality === ''
        ) {
            throw new Exception(
                "Complete passenger details are required for Passenger " .
                ($index + 1)
            );
        }


        /* -------------------------------------------------
           CHECK SEAT
        ------------------------------------------------- */

        $checkSeat->bind_param(
            "is",
            $flight_id,
            $seatNo
        );

        $checkSeat->execute();

        $seatResult = $checkSeat->get_result();

        if ($seatResult->num_rows === 0) {
            throw new Exception(
                "Seat " . $seatNo . " does not exist."
            );
        }

        $seatInfo = $seatResult->fetch_assoc();

        $seatStatus = strtolower(
            trim($seatInfo['status'])
        );

        $seatClass = trim(
            $seatInfo['seat_class']
        );


        /* -------------------------------------------------
           CHECK BOOKED
        ------------------------------------------------- */

        if ($seatStatus === 'booked') {
            throw new Exception(
                "Seat " . $seatNo . " is already booked."
            );
        }


        /* -------------------------------------------------
           PRICE ACCORDING TO SEAT CLASS
        ------------------------------------------------- */

        $classLower = strtolower($seatClass);

        if ($classLower === 'premium') {

            $price = (float)$originalBooking['premium_price'];

            if ($price <= 0) {
                $price = (float)$originalBooking['price'];
            }

        } elseif ($classLower === 'business') {

            $price = (float)$originalBooking['business_price'];

            if ($price <= 0) {
                $price = (float)$originalBooking['price'];
            }

        } else {

            $price = (float)$originalBooking['economy_price'];

            if ($price <= 0) {
                $price = (float)$originalBooking['price'];
            }
        }


        if ($price <= 0) {
            throw new Exception(
                "Invalid price for seat " . $seatNo
            );
        }


        $totalBeforeDiscount += $price;


        $bookingRows[] = [
            'name' => $name,
            'age' => $age,
            'gender' => $gender,
            'mobile' => $mobile,
            'email' => $email,
            'nationality' => $nationality,
            'seat_no' => $seatNo,
            'seat_class' => $seatClass,
            'price' => $price
        ];
    }


    /* -------------------------------------------------
       DISCOUNT
    ------------------------------------------------- */

    $discountAmount =
        ($totalBeforeDiscount * $discountPercent) / 100;

    $finalTotal =
        $totalBeforeDiscount - $discountAmount;


    /* -------------------------------------------------
       USE ORIGINAL BOOKING FOR FIRST PASSENGER
       INSTEAD OF DELETING IT
    ------------------------------------------------- */

    $firstPassenger = $bookingRows[0];

    $firstDiscount =
        ($firstPassenger['price'] * $discountPercent) / 100;

    $firstTotal =
        $firstPassenger['price'] - $firstDiscount;


    $updateOriginal = $conn->prepare("
        UPDATE bookings
        SET
            passenger_name = ?,
            age = ?,
            gender = ?,
            mobile = ?,
            email = ?,
            nationality = ?,
            seat_no = ?,
            seat_class = ?,
            no_of_seats = 1,
            discount = ?,
            total_amount = ?,
            payment_status = 'Pending'
        WHERE id = ?
    ");

    if (!$updateOriginal) {
        throw new Exception(
            "Unable to prepare booking update."
        );
    }


    /*
       CORRECT bind_param TYPES:
       s = name
       i = age
       s = gender
       s = mobile
       s = email
       s = nationality
       s = seat
       s = class
       d = discount
       d = total
       i = booking id
    */

    $updateOriginal->bind_param(
        "sissssssddi",
        $firstPassenger['name'],
        $firstPassenger['age'],
        $firstPassenger['gender'],
        $firstPassenger['mobile'],
        $firstPassenger['email'],
        $firstPassenger['nationality'],
        $firstPassenger['seat_no'],
        $firstPassenger['seat_class'],
        $firstDiscount,
        $firstTotal,
        $booking_id
    );


    if (!$updateOriginal->execute()) {
        throw new Exception(
            "First passenger booking could not be updated."
        );
    }


    /* -------------------------------------------------
       SAVE BOOKING IDs
    ------------------------------------------------- */

    $bookingIds = [];

    $bookingIds[] = $booking_id;


    /* -------------------------------------------------
       INSERT ADDITIONAL PASSENGERS
    ------------------------------------------------- */

    for ($i = 1; $i < count($bookingRows); $i++) {

        $passenger = $bookingRows[$i];

        $passengerDiscount =
            ($passenger['price'] * $discountPercent) / 100;

        $passengerTotal =
            $passenger['price'] - $passengerDiscount;

        $noOfSeats = 1;


        /*
           CORRECT TYPE STRING:

           i = user_id
           i = flight_id
           s = passenger name
           i = age
           s = gender
           s = mobile
           s = email
           s = nationality
           s = seat
           s = seat class
           i = no_of_seats
           d = discount
           d = total
        */

        $insertBooking->bind_param(
            "iisissssssidd",
            $user_id,
            $flight_id,
            $passenger['name'],
            $passenger['age'],
            $passenger['gender'],
            $passenger['mobile'],
            $passenger['email'],
            $passenger['nationality'],
            $passenger['seat_no'],
            $passenger['seat_class'],
            $noOfSeats,
            $passengerDiscount,
            $passengerTotal
        );


        if (!$insertBooking->execute()) {
            throw new Exception(
                "Booking could not be saved for Passenger " .
                ($i + 1)
            );
        }


        $bookingIds[] = $conn->insert_id;
    }


    /* -------------------------------------------------
       MARK ALL SELECTED SEATS AS BOOKED
    ------------------------------------------------- */

    $updateSeat = $conn->prepare("
        UPDATE seats
        SET status = 'Booked'
        WHERE flight_id = ?
          AND seat_no = ?
    ");

    if (!$updateSeat) {
        throw new Exception(
            "Unable to update seat status."
        );
    }


    foreach ($bookingRows as $passenger) {

        $passengerSeat = $passenger['seat_no'];

        $updateSeat->bind_param(
            "is",
            $flight_id,
            $passengerSeat
        );

        if (!$updateSeat->execute()) {
            throw new Exception(
                "Seat " . $passengerSeat .
                " could not be booked."
            );
        }
    }


    /* -------------------------------------------------
       COMMIT
    ------------------------------------------------- */

    $conn->commit();


    /* -------------------------------------------------
       STORE GROUP INFORMATION
    ------------------------------------------------- */

    $_SESSION['multi_booking'] = [
        'booking_ids' => $bookingIds,
        'booking_id' => $booking_id,
        'user_id' => $user_id,
        'flight_id' => $flight_id,
        'seat_count' => $seatCount,
        'discount_percent' => $discountPercent,
        'discount_amount' => $discountAmount,
        'total_before_discount' => $totalBeforeDiscount,
        'final_total' => $finalTotal
    ];


    /* -------------------------------------------------
       GO TO PAYMENT
    ------------------------------------------------- */

    header(
        "Location: payment.php?booking_id=" .
        $booking_id
    );

    exit();


} catch (Exception $e) {

    $conn->rollback();

    echo "<script>
        alert(" .
        json_encode($e->getMessage()) .
        ");
        window.history.back();
    </script>";

    exit();
}


$conn->close();
?>