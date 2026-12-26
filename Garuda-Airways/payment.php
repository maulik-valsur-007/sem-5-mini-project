<?php

session_start();

include "backend/config.php";


/* ==========================
   CHECK BOOKING ID
========================== */

if (!isset($_GET['booking_id'])) {
    die("Invalid Booking");
}

$booking_id = (int)$_GET['booking_id'];


/* ==========================
   GET MAIN BOOKING
========================== */

$stmt = $conn->prepare("
    SELECT
        bookings.*,
        flights.airline,
        flights.flight_no,
        flights.departure,
        flights.destination,
        flights.departure_date,
        flights.departure_time,
        flights.arrival_time,
        flights.class,
        flights.price,
        flights.premium_price,
        flights.business_price,
        flights.economy_price
    FROM bookings

    INNER JOIN flights
        ON bookings.flight_id = flights.id

    WHERE bookings.id = ?
");

$stmt->bind_param("i", $booking_id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows == 0) {
    die("Booking Not Found");
}

$row = $result->fetch_assoc();


/* ==========================
   GET ALL BOOKING IDS
========================== */

$booking_ids = [$booking_id];


if (
    isset($_SESSION['multi_booking']['booking_ids']) &&
    is_array($_SESSION['multi_booking']['booking_ids'])
) {

    $booking_ids = array_map(
        'intval',
        $_SESSION['multi_booking']['booking_ids']
    );

    if (!in_array($booking_id, $booking_ids)) {
        $booking_ids[] = $booking_id;
    }
}


/* ==========================
   GET ALL PASSENGERS
========================== */

$placeholders = implode(
    ',',
    array_fill(0, count($booking_ids), '?')
);

$types = str_repeat(
    'i',
    count($booking_ids)
);


$sql = "
    SELECT
        b.*,
        f.airline,
        f.flight_no,
        f.departure,
        f.destination,
        f.departure_date,
        f.departure_time,
        f.arrival_time,
        f.class,
        f.price,
        f.premium_price,
        f.business_price,
        f.economy_price

    FROM bookings b

    INNER JOIN flights f
        ON b.flight_id = f.id

    WHERE b.id IN ($placeholders)

    ORDER BY b.id ASC
";


$stmt2 = $conn->prepare($sql);

$stmt2->bind_param(
    $types,
    ...$booking_ids
);

$stmt2->execute();

$allBookingsResult = $stmt2->get_result();


/* ==========================
   CALCULATE TOTAL
========================== */

$passengers = [];

$totalBeforeDiscount = 0;

$totalDiscount = 0;

$finalTotal = 0;


while ($booking = $allBookingsResult->fetch_assoc()) {

    $seatClass = strtolower(
        trim($booking['seat_class'])
    );


    /* ==========================
       CLASS PRICE
    ========================== */

    if ($seatClass === "premium") {

        $fare = !empty($booking['premium_price'])
            ? (float)$booking['premium_price']
            : (float)$booking['price'];

    }

    elseif ($seatClass === "business") {

        $fare = !empty($booking['business_price'])
            ? (float)$booking['business_price']
            : (float)$booking['price'];

    }

    else {

        $fare = !empty($booking['economy_price'])
            ? (float)$booking['economy_price']
            : (float)$booking['price'];
    }


    $discount = (float)$booking['discount'];

    $amount = (float)$booking['total_amount'];


    if ($amount <= 0) {

        $amount = max(
            0,
            $fare - $discount
        );
    }


    $totalBeforeDiscount += $fare;

    $totalDiscount += $discount;

    $finalTotal += $amount;


    $passengers[] = [

        "name" => $booking['passenger_name'],

        "seat" => $booking['seat_no'],

        "class" => $booking['seat_class'],

        "fare" => $fare,

        "amount" => $amount

    ];
}


if ($finalTotal <= 0) {

    $finalTotal = max(
        0,
        $totalBeforeDiscount - $totalDiscount
    );
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Secure Payment | Garuda Airways
</title>


<!-- PAYMENT CSS -->

<link rel="stylesheet"
href="css/payment.css">


<!-- GOOGLE FONT -->

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">


<!-- FONT AWESOME -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>


<body>


<section class="payment">


<div class="payment-container">


<!-- ==========================
     HEADER
========================== -->

<div class="payment-header">


<div class="brand">

<div class="brand-icon">

<i class="fa-solid fa-plane"></i>

</div>


<div>

<h1>
Garuda Airways
</h1>

<p>
Online Air Reservation
</p>

</div>

</div>


<div class="secure-badge">

<i class="fa-solid fa-shield-halved"></i>

Secure Payment

</div>


</div>



<!-- ==========================
     PAGE TITLE
========================== -->

<div class="page-title">

<h2>
Complete Your Payment
</h2>

<p>
Review your booking details before making payment.
</p>

</div>



<div class="payment-grid">



<!-- =================================================
     LEFT SIDE
================================================= -->

<div>



<!-- ==========================
     FLIGHT DETAILS
========================== -->

<div class="payment-card">


<div class="card-title">

<i class="fa-solid fa-plane-departure"></i>

<h3>
Flight Details
</h3>

</div>


<div class="airline-name">

<?php
echo htmlspecialchars(
    $row['airline']
);
?>

&nbsp; • &nbsp;

Flight

<?php
echo htmlspecialchars(
    $row['flight_no']
);
?>

</div>



<div class="route">


<div class="city">

<strong>

<?php
echo htmlspecialchars(
    $row['departure']
);
?>

</strong>

<span>
Departure
</span>

</div>



<div class="route-line">

<i class="fa-solid fa-plane"></i>

</div>



<div class="city">

<strong>

<?php
echo htmlspecialchars(
    $row['destination']
);
?>

</strong>

<span>
Destination
</span>

</div>


</div>



<!-- FLIGHT INFORMATION -->

<div class="flight-info">


<div class="info-box">

<span>
Date
</span>

<strong>

<?php

echo date(
    "d M Y",
    strtotime($row['departure_date'])
);

?>

</strong>

</div>



<div class="info-box">

<span>
Departure
</span>

<strong>

<?php

echo date(
    "h:i A",
    strtotime($row['departure_time'])
);

?>

</strong>

</div>



<div class="info-box">

<span>
Arrival
</span>

<strong>

<?php

echo date(
    "h:i A",
    strtotime($row['arrival_time'])
);

?>

</strong>

</div>


</div>


</div>



<!-- ==========================
     PASSENGERS
========================== -->

<div class="payment-card passenger-card">


<div class="card-title">

<i class="fa-solid fa-users"></i>

<h3>
Passenger Details
</h3>

</div>



<?php foreach (
    $passengers as $index => $passenger
): ?>


<div class="passenger-row">


<div class="passenger-left">


<div class="passenger-icon">

<i class="fa-solid fa-user"></i>

</div>


<div>

<div class="passenger-name">

<?php

echo htmlspecialchars(
    $passenger['name']
);

?>

</div>


<div class="passenger-seat">

Seat:

<?php

echo htmlspecialchars(
    $passenger['seat']
);

?>

</div>

</div>


</div>



<div class="class-badge">

<?php

echo htmlspecialchars(
    $passenger['class']
);

?>

</div>


</div>


<?php endforeach; ?>


</div>


</div>



<!-- =================================================
     RIGHT SIDE
================================================= -->

<div>


<form
action="ticket.php"
method="GET"
>


<input
type="hidden"
name="booking_id"
value="<?php echo $booking_id; ?>"
>



<!-- ==========================
     PAYMENT METHOD
========================== -->

<div class="payment-card">


<div class="card-title">

<i class="fa-solid fa-credit-card"></i>

<h3>
Payment Method
</h3>

</div>



<div class="method-list">



<!-- CREDIT CARD -->

<div class="method">

<input
type="radio"
id="credit"
name="payment"
value="Credit Card"
required
>

<label for="credit">

<i class="fa-regular fa-credit-card"></i>

<div>

<span>
Credit Card
</span>

<small>
Visa / Mastercard / RuPay
</small>

</div>

</label>

</div>



<!-- DEBIT CARD -->

<div class="method">

<input
type="radio"
id="debit"
name="payment"
value="Debit Card"
>

<label for="debit">

<i class="fa-solid fa-credit-card"></i>

<div>

<span>
Debit Card
</span>

<small>
Secure debit card payment
</small>

</div>

</label>

</div>



<!-- UPI -->

<div class="method">

<input
type="radio"
id="upi"
name="payment"
value="UPI"
>

<label for="upi">

<i class="fa-brands fa-google-pay"></i>

<div>

<span>
UPI Payment
</span>

<small>
Google Pay / PhonePe / Paytm
</small>

</div>

</label>

</div>



<!-- NET BANKING -->

<div class="method">

<input
type="radio"
id="bank"
name="payment"
value="Net Banking"
>

<label for="bank">

<i class="fa-solid fa-building-columns"></i>

<div>

<span>
Net Banking
</span>

<small>
All major Indian banks
</small>

</div>

</label>

</div>



<!-- AIRPORT -->

<div class="method">

<input
type="radio"
id="cash"
name="payment"
value="Cash"
>

<label for="cash">

<i class="fa-solid fa-money-bill-wave"></i>

<div>

<span>
Pay at Airport
</span>

<small>
Payment at airport counter
</small>

</div>

</label>

</div>


</div>


</div>



<!-- ==========================
     FARE SUMMARY
========================== -->

<div class="payment-card price-card">


<div class="card-title">

<i class="fa-solid fa-receipt"></i>

<h3>
Fare Summary
</h3>

</div>



<div class="price-line">

<span>
Base Fare
</span>

<strong>

₹<?php

echo number_format(
    $totalBeforeDiscount
);

?>

</strong>

</div>



<?php if (
    $totalDiscount > 0
): ?>


<div class="price-line">

<span>
Discount
</span>

<strong class="discount">

-₹<?php

echo number_format(
    $totalDiscount
);

?>

</strong>

</div>


<?php endif; ?>



<div class="total-line">

<span>
Total Payable
</span>

<strong>

₹<?php

echo number_format(
    $finalTotal
);

?>

</strong>

</div>



<!-- PAY BUTTON -->

<div class="pay-btn">

<button
type="submit"
>

<i class="fa-solid fa-lock"></i>

Pay ₹<?php

echo number_format(
    $finalTotal
);

?>

</button>

</div>



<div class="security-note">

<i class="fa-solid fa-shield-halved"></i>

Secure checkout

<span>•</span>

Protected booking

</div>


</div>


</form>


</div>


</div>


</div>


</section>


</body>

</html>