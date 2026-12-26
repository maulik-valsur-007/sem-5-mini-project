<?php
session_start();
include "../backend/config.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT
bookings.*,
users.fullname,
flights.flight_no,
flights.departure,
flights.destination

FROM bookings

INNER JOIN users
ON bookings.user_id = users.id

INNER JOIN flights
ON bookings.flight_id = flights.id

ORDER BY bookings.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Bookings</title>

<link rel="stylesheet" href="admin.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<div class="dashboard">

<h1>All Bookings</h1>

<table class="admin-table">

<tr>

<th>ID</th>
<th>Passenger</th>
<th>Flight</th>
<th>Route</th>
<th>Seat</th>
<th>Date</th>

</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['flight_no']; ?></td>

<td><?php echo $row['departure']; ?> → <?php echo $row['destination']; ?></td>

<td><?php echo $row['seat_no']; ?></td>

<td><?php echo $row['booking_date']; ?></td>

</tr>

<?php } ?>

</table>

<br><br>

<a href="dashboard.php" class="dashboard-btn">

← Back to Dashboard

</a>

</div>

</body>

</html>