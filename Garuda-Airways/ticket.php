<?php
session_start();
include "backend/config.php";

if(!isset($_GET['booking_id'])){
    die("Invalid Booking");
}

$booking_id = $_GET['booking_id'];

$sql = "SELECT
bookings.*,
flights.airline,
flights.flight_no,
flights.departure,
flights.destination,
flights.departure_date,
flights.departure_time,
flights.arrival_time,
flights.class,
flights.price

FROM bookings

INNER JOIN flights
ON bookings.flight_id=flights.id

WHERE bookings.id='$booking_id'";

$result=$conn->query($sql);

if($result->num_rows==0){

die("Ticket Not Found");

}

$row=$result->fetch_assoc();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Flight Ticket | Garuda Airways</title>

<link rel="stylesheet" href="css/ticket.css">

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

<div class="ticket-container">

<h1>Garuda Airways</h1>

<h2>E-Ticket</h2>

<div class="ticket">
<div class="ticket-header">

    <div>
        <h3><?php echo $row['airline']; ?></h3>
        <p><?php echo $row['flight_no']; ?></p>
    </div>

    <div class="status">
        CONFIRMED
    </div>

</div>

<div class="ticket-body">

    <div class="ticket-item">
        <span>Passenger</span>
        <h3><?php echo $row['passenger_name']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>Flight</span>
        <h3><?php echo $row['flight_no']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>From</span>
        <h3><?php echo $row['departure']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>To</span>
        <h3><?php echo $row['destination']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>Date</span>
        <h3><?php echo date("d M Y",strtotime($row['departure_date'])); ?></h3>
    </div>

    <div class="ticket-item">
        <span>Departure</span>
        <h3><?php echo date("h:i A",strtotime($row['departure_time'])); ?></h3>
    </div>

    <div class="ticket-item">
        <span>Arrival</span>
        <h3><?php echo date("h:i A",strtotime($row['arrival_time'])); ?></h3>
    </div>

    <div class="ticket-item">
        <span>Seat</span>
        <h3><?php echo $row['seat_no']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>Class</span>
        <h3><?php echo $row['class']; ?></h3>
    </div>

    <div class="ticket-item">
        <span>Price</span>
        <h3>₹<?php echo number_format($row['price']); ?></h3>
    </div>

</div>

<div class="ticket-footer">

    <button onclick="window.print()" class="print-btn">
        <i class="fa-solid fa-print"></i>
        Print Ticket
    </button>

    <a href="home.php">
        <button class="home-btn">
            <i class="fa-solid fa-house"></i>
            Back to Home
        </button>
    </a>

</div>

</div>

</div>

</body>

</html>