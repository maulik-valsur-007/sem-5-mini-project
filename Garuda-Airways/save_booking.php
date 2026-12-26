<?php
session_start();
include "backend/config.php";

// User login check
if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

// Form data
$flight_id = $_POST['flight_id'];
$passenger_name = $_POST['passenger_name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$nationality = $_POST['nationality'];

// Temporary seat
$seat_no = "";

// Current booking date
$booking_date = date("Y-m-d");

// Insert Booking
$sql = "INSERT INTO bookings
(user_id, flight_id, passenger_name, age, gender, mobile, email, nationality, seat_no, booking_date)
VALUES
('$user_id','$flight_id','$passenger_name','$age','$gender','$mobile','$email','$nationality','$seat_no','$booking_date')";

if($conn->query($sql)){

    $booking_id = $conn->insert_id;

    header("Location: seat-selection.php?booking_id=".$booking_id);

}else{

    echo "Booking Failed : ".$conn->error;

}

$conn->close();
?>