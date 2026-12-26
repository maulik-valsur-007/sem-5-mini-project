<?php
include "backend/config.php";

if(!isset($_GET['flight_id'])){
    header("Location: home.php");
    exit();
}

$flight_id = $_GET['flight_id'];

$sql = "SELECT * FROM flights WHERE id='$flight_id'";
$result = $conn->query($sql);

if($result->num_rows == 0){
    die("Flight Not Found");
}

$flight = $result->fetch_assoc();
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Flight | Garuda Airways</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/booking.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<section class="booking">

<div class="booking-container">

<h1>Flight Booking</h1>

<div class="flight-info">

<h2>
<i class="fa-solid fa-plane"></i>

<?php echo $flight['airline']; ?>

</h2>

<div class="info-grid">

<div>

<span>Flight Number</span>

<h3><?php echo $flight['flight_no']; ?></h3>

</div>

<div>

<span>Departure</span>

<h3><?php echo $flight['departure']; ?></h3>

</div>

<div>

<span>Destination</span>

<h3><?php echo $flight['destination']; ?></h3>

</div>

<div>

<span>Date</span>

<h3><?php echo date("d M Y",strtotime($flight['departure_date'])); ?></h3>

</div>

<div>

<span>Departure Time</span>

<h3><?php echo date("h:i A",strtotime($flight['departure_time'])); ?></h3>

</div>

<div>

<span>Arrival Time</span>

<h3><?php echo date("h:i A",strtotime($flight['arrival_time'])); ?></h3>

</div>

<div>

<span>Travel Class</span>

<h3><?php echo $flight['class']; ?></h3>

</div>

<div>

<span>Price</span>

<h3>₹<?php echo number_format($flight['price']); ?></h3>

</div>

</div>

</div>

<form action="save_booking.php" method="POST" class="booking-form">

<input type="hidden" name="flight_id" value="<?php echo $flight['id']; ?>">
<div class="form-grid">

    <div class="input-box">

        <label>Full Name</label>

        <input type="text" name="passenger_name" placeholder="Enter Full Name" required>

    </div>

    <div class="input-box">

        <label>Age</label>

        <input type="number" name="age" min="1" max="120" placeholder="Enter Age" required>

    </div>

    <div class="input-box">

        <label>Gender</label>

        <select name="gender" required>

            <option value="">Select Gender</option>

            <option value="Male">Male</option>

            <option value="Female">Female</option>

            <option value="Other">Other</option>

        </select>

    </div>

    <div class="input-box">

        <label>Mobile Number</label>

        <input type="tel" name="mobile" placeholder="Enter Mobile Number" required>

    </div>

    <div class="input-box">

        <label>Email Address</label>

        <input type="email" name="email" placeholder="Enter Email Address" required>

    </div>

    <div class="input-box">

        <label>Nationality</label>

        <input type="text" name="nationality" placeholder="Enter Nationality" required>

    </div>

</div>

<div class="booking-summary">

    <h2>Booking Summary</h2>

    <p><strong>Flight :</strong> <?php echo $flight['flight_no']; ?></p>

    <p><strong>Route :</strong> <?php echo $flight['departure']; ?> → <?php echo $flight['destination']; ?></p>

    <p><strong>Travel Class :</strong> <?php echo $flight['class']; ?></p>

    <p><strong>Total Fare :</strong> ₹<?php echo number_format($flight['price']); ?></p>

</div>

<div class="btn-area">

    <button type="submit" class="continue-btn">

        <i class="fa-solid fa-arrow-right"></i>

        Continue to Seat Selection

    </button>

</div>
</form>

</div>

</section>

</body>

</html>