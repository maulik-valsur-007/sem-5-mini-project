<?php
session_start();
include "../backend/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: flights.php");
    exit();
}

$id = (int)$_GET['id'];

/* GET FLIGHT */
$stmt = $conn->prepare("SELECT * FROM flights WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Flight Not Found");
}

$row = $result->fetch_assoc();
$stmt->close();

$error = "";


/* UPDATE FLIGHT */
if (isset($_POST['update_flight'])) {

    $airline = trim($_POST['airline'] ?? "");
    $flight_no = trim($_POST['flight_no'] ?? "");
    $departure = trim($_POST['departure'] ?? "");
    $destination = trim($_POST['destination'] ?? "");
    $departure_date = $_POST['departure_date'] ?? "";
    $departure_time = $_POST['departure_time'] ?? "";
    $arrival_time = $_POST['arrival_time'] ?? "";
    $class = $_POST['class'] ?? "Economy";
    $price = floatval($_POST['price'] ?? 0);

    if (
        $airline === "" ||
        $flight_no === "" ||
        $departure === "" ||
        $destination === "" ||
        $departure_date === "" ||
        $departure_time === "" ||
        $arrival_time === ""
    ) {

        $error = "Please fill all required fields.";

    } elseif ($price < 0) {

        $error = "Ticket price cannot be negative.";

    } else {

        $update = $conn->prepare(
            "UPDATE flights SET
                airline = ?,
                flight_no = ?,
                departure = ?,
                destination = ?,
                departure_date = ?,
                departure_time = ?,
                arrival_time = ?,
                class = ?,
                price = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssssssssdi",
            $airline,
            $flight_no,
            $departure,
            $destination,
            $departure_date,
            $departure_time,
            $arrival_time,
            $class,
            $price,
            $id
        );

        if ($update->execute()) {

            $update->close();

            header("Location: flights.php");
            exit();

        } else {

            $error = "Failed to update flight.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Flight | Garuda Airways</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<!-- ONLY EDIT FLIGHT CSS -->
<link rel="stylesheet" href="edit-flight.css">

</head>


<body>

<div class="edit-container">


    <!-- HEADER -->

    <div class="page-header">

        <div class="header-left">

            <div class="header-icon">
                <i class="fa-solid fa-plane"></i>
            </div>

            <div>

                <h1>Edit Flight</h1>

                <p>
                    Update and manage flight information
                </p>

            </div>

        </div>


        <a href="flights.php" class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Flights

        </a>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>


    <!-- MAIN CARD -->

    <div class="edit-card">


        <div class="card-header">

            <div>

                <i class="fa-solid fa-plane-departure"></i>

                <span>Flight Information</span>

            </div>

        </div>


        <form method="POST">


            <div class="form-grid">


                <!-- AIRLINE -->

                <div class="form-group">

                    <label>
                        Airline Name <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="airline"
                        value="<?php echo htmlspecialchars($row['airline']); ?>"
                        required
                    >

                </div>


                <!-- FLIGHT NUMBER -->

                <div class="form-group">

                    <label>
                        Flight Number <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="flight_no"
                        value="<?php echo htmlspecialchars($row['flight_no']); ?>"
                        required
                    >

                </div>


                <!-- CLASS -->

                <div class="form-group">

                    <label>
                        Class <span>*</span>
                    </label>

                    <select name="class" required>

                        <option value="Economy"
                            <?php
                            if ($row['class'] == "Economy")
                                echo "selected";
                            ?>>
                            Economy
                        </option>

                        <option value="Business"
                            <?php
                            if ($row['class'] == "Business")
                                echo "selected";
                            ?>>
                            Business
                        </option>

                        <option value="First Class"
                            <?php
                            if ($row['class'] == "First Class")
                                echo "selected";
                            ?>>
                            First Class
                        </option>

                    </select>

                </div>


                <!-- FROM -->

                <div class="form-group">

                    <label>
                        Departure / From <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="departure"
                        value="<?php echo htmlspecialchars($row['departure']); ?>"
                        required
                    >

                </div>


                <!-- TO -->

                <div class="form-group">

                    <label>
                        Destination / To <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="destination"
                        value="<?php echo htmlspecialchars($row['destination']); ?>"
                        required
                    >

                </div>


                <!-- DATE -->

                <div class="form-group">

                    <label>
                        Departure Date <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="departure_date"
                        value="<?php echo htmlspecialchars($row['departure_date']); ?>"
                        required
                    >

                </div>


                <!-- DEPARTURE TIME -->

                <div class="form-group">

                    <label>
                        Departure Time <span>*</span>
                    </label>

                    <input
                        type="time"
                        name="departure_time"
                        value="<?php echo htmlspecialchars($row['departure_time']); ?>"
                        required
                    >

                </div>


                <!-- ARRIVAL TIME -->

                <div class="form-group">

                    <label>
                        Arrival Time <span>*</span>
                    </label>

                    <input
                        type="time"
                        name="arrival_time"
                        value="<?php echo htmlspecialchars($row['arrival_time']); ?>"
                        required
                    >

                </div>


                <!-- PRICE -->

                <div class="form-group">

                    <label>
                        Ticket Price <span>*</span>
                    </label>

                    <div class="price-wrapper">

                        <span>₹</span>

                        <input
                            type="number"
                            name="price"
                            min="0"
                            step="0.01"
                            value="<?php echo htmlspecialchars($row['price']); ?>"
                            required
                        >

                    </div>

                </div>

            </div>


            <!-- ACTIONS -->

            <div class="form-actions">

                <a href="flights.php" class="cancel-btn">

                    <i class="fa-solid fa-xmark"></i>

                    Cancel

                </a>


                <button
                    type="submit"
                    name="update_flight"
                    class="update-btn"
                >

                    <i class="fa-solid fa-pen-to-square"></i>

                    Update Flight

                </button>

            </div>


        </form>

    </div>

</div>


</body>

</html>