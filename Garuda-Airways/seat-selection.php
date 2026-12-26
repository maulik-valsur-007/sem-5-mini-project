<?php
session_start();
include "backend/config.php";

if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    die("Invalid Booking");
}

$booking_id = (int)$_GET['booking_id'];

/* Get Booking + Flight Details */
$sql = "SELECT
            bookings.*,
            flights.id AS flight_id,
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
            ON bookings.flight_id = flights.id
        WHERE bookings.id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Booking Not Found");
}

$booking = $result->fetch_assoc();

$flight_id = (int)$booking['flight_id'];
$currentSeat = $booking['seat_no'] ?? "";

/* Get Seats */
$seatSql = "SELECT id, seat_no, seat_class, status
            FROM seats
            WHERE flight_id = ?
            ORDER BY id ASC";

$seatStmt = $conn->prepare($seatSql);
$seatStmt->bind_param("i", $flight_id);
$seatStmt->execute();

$seatResult = $seatStmt->get_result();

$premiumSeats = [];
$businessSeats = [];
$economySeats = [];

while ($seat = $seatResult->fetch_assoc()) {

    $class = strtolower(trim($seat['seat_class']));

    if ($class == "premium") {
        $premiumSeats[] = $seat;
    } elseif ($class == "business") {
        $businessSeats[] = $seat;
    } else {
        $economySeats[] = $seat;
    }
}

/* Display Seat Section */
function displaySeatSection($title, $icon, $seats)
{
    if (empty($seats)) {
        return;
    }

    echo '<div class="seat-section">';

    echo '<h2>';
    echo '<i class="' . htmlspecialchars($icon) . '"></i> ';
    echo htmlspecialchars($title);
    echo '</h2>';

    echo '<div class="seat-layout">';

    foreach ($seats as $seat) {

        $seatNo = htmlspecialchars($seat['seat_no']);
        $status = htmlspecialchars($seat['status']);

        $isBooked = strtolower($status) == "booked";

        $className = $isBooked ? "seat booked" : "seat available";

        echo '<button
                type="button"
                class="' . $className . '"
                data-seat="' . $seatNo . '"
                data-status="' . $status . '"
                data-class="' . htmlspecialchars($seat['seat_class']) . '"
                ' . ($isBooked ? 'disabled' : '') . '
              >';

        echo '<span class="seat-number">' . $seatNo . '</span>';

        if ($isBooked) {
            echo '<i class="fa-solid fa-xmark"></i>';
        } else {
            echo '<i class="fa-solid fa-chair"></i>';
        }

        echo '</button>';
    }

    echo '</div>';
    echo '</div>';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Seat Selection | Garuda Airways</title>

<link rel="stylesheet" href="css/seat-selection.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="seat-page">

    <!-- HEADER -->

    <div class="page-header">

        <h1>
            <i class="fa-solid fa-chair"></i>
            Select Your Seats
        </h1>

        <p>
            <?php echo htmlspecialchars($booking['airline']); ?>
            -
            <?php echo htmlspecialchars($booking['flight_no']); ?>
        </p>

    </div>


    <!-- FLIGHT DETAILS -->

    <div class="flight-details">

        <div class="flight-location">

            <div>
                <span>From</span>
                <strong>
                    <?php echo htmlspecialchars($booking['departure']); ?>
                </strong>
            </div>

            <i class="fa-solid fa-plane"></i>

            <div>
                <span>To</span>
                <strong>
                    <?php echo htmlspecialchars($booking['destination']); ?>
                </strong>
            </div>

        </div>

        <div class="flight-info">

            <div>
                <span>Flight</span>
                <strong>
                    <?php echo htmlspecialchars($booking['flight_no']); ?>
                </strong>
            </div>

            <div>
                <span>Date</span>
                <strong>
                    <?php echo date("d M Y", strtotime($booking['departure_date'])); ?>
                </strong>
            </div>

            <div>
                <span>Departure</span>
                <strong>
                    <?php echo date("h:i A", strtotime($booking['departure_time'])); ?>
                </strong>
            </div>

            <div>
                <span>Arrival</span>
                <strong>
                    <?php echo date("h:i A", strtotime($booking['arrival_time'])); ?>
                </strong>
            </div>

        </div>

    </div>


    <!-- LEGEND -->

    <div class="legend">

        <div>
            <span class="legend-box available-box"></span>
            Available
        </div>

        <div>
            <span class="legend-box selected-box"></span>
            Selected
        </div>

        <div>
            <span class="legend-box booked-box"></span>
            Booked
        </div>

        <div>
            <span class="legend-box male-box"></span>
            Male Passenger
        </div>

        <div>
            <span class="legend-box female-box"></span>
            Female Passenger
        </div>

    </div>


    <!-- SEATS -->

    <div class="seats-container">

        <?php

        displaySeatSection(
            "Premium Class",
            "fa-solid fa-crown",
            $premiumSeats
        );

        displaySeatSection(
            "Business Class",
            "fa-solid fa-briefcase",
            $businessSeats
        );

        displaySeatSection(
            "Economy Class",
            "fa-solid fa-plane",
            $economySeats
        );

        ?>

    </div>


    <!-- SELECTED SEAT SUMMARY -->

    <div class="selection-summary">

        <h2>
            <i class="fa-solid fa-list-check"></i>
            Selected Seats
        </h2>

        <div id="selectedSeatsDisplay">
            <p class="no-seat">
                No seats selected
            </p>
        </div>

        <div class="summary-row">

            <span>
                Number of Seats
            </span>

            <strong id="seatCount">
                0
            </strong>

        </div>

        <div
            id="discountMessage"
            class="discount-message"
            style="display:none;"
        >
            <i class="fa-solid fa-tag"></i>
            10% discount applied for 3 or more seats!
        </div>

    </div>


    <!-- PASSENGER DETAILS -->

    <div
        id="passengerContainer"
        class="passenger-container"
    >

        <!-- Passenger forms will be generated by JavaScript -->

    </div>


    <!-- CONTINUE -->

    <form
        action="update-seat.php"
        method="POST"
        id="seatForm"
    >

        <input
            type="hidden"
            name="booking_id"
            value="<?php echo $booking_id; ?>"
        >

        <input
            type="hidden"
            name="selected_seats"
            id="selectedSeats"
            value=""
        >

        <input
            type="hidden"
            name="passenger_data"
            id="passengerData"
            value=""
        >

        <div class="continue-section">

            <button
                type="submit"
                class="continue-btn"
                id="continueBtn"
            >

                <i class="fa-solid fa-arrow-right"></i>

                Continue to Payment

            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const seats = document.querySelectorAll(
        ".seat.available"
    );

    const selectedSeatsDisplay =
        document.getElementById("selectedSeatsDisplay");

    const seatCount =
        document.getElementById("seatCount");

    const discountMessage =
        document.getElementById("discountMessage");

    const passengerContainer =
        document.getElementById("passengerContainer");

    const selectedSeatsInput =
        document.getElementById("selectedSeats");

    const passengerDataInput =
        document.getElementById("passengerData");

    const seatForm =
        document.getElementById("seatForm");

    let selectedSeats = [];


    /* =========================
       SEAT CLICK
    ========================= */

    seats.forEach(function (seat) {

        seat.addEventListener("click", function () {

            const seatNo =
                seat.dataset.seat;

            const seatClass =
                seat.dataset.class;


            /* REMOVE SEAT */

            const existingIndex =
                selectedSeats.findIndex(
                    item => item.seat === seatNo
                );


            if (existingIndex !== -1) {

                selectedSeats.splice(
                    existingIndex,
                    1
                );

                seat.classList.remove("selected");

                seat.classList.add("available");

                seat.innerHTML =
                    '<span class="seat-number">' +
                    seatNo +
                    '</span>' +
                    '<i class="fa-solid fa-chair"></i>';

            }

            /* ADD SEAT */

            else {

                selectedSeats.push({
                    seat: seatNo,
                    seatClass: seatClass,
                    gender: ""
                });

                seat.classList.remove("available");

                seat.classList.add("selected");

                seat.innerHTML =
                    '<span class="seat-number">' +
                    seatNo +
                    '</span>' +
                    '<i class="fa-solid fa-check"></i>';

            }


            updateSelection();

        });

    });


    /* =========================
       UPDATE SELECTION
    ========================= */

    function updateSelection() {

        seatCount.textContent =
            selectedSeats.length;


        /* Hidden selected seats */

        selectedSeatsInput.value =
            selectedSeats
                .map(item => item.seat)
                .join(",");


        /* Discount */

        if (selectedSeats.length >= 3) {

            discountMessage.style.display =
                "block";

        } else {

            discountMessage.style.display =
                "none";

        }


        /* Selected seats display */

        if (selectedSeats.length === 0) {

            selectedSeatsDisplay.innerHTML =
                '<p class="no-seat">' +
                'No seats selected' +
                '</p>';

        } else {

            selectedSeatsDisplay.innerHTML = "";

            selectedSeats.forEach(function (item) {

                const badge =
                    document.createElement("div");

                badge.className =
                    "selected-seat-badge";

                badge.innerHTML =
                    '<i class="fa-solid fa-chair"></i> ' +
                    item.seat +
                    ' (' +
                    item.seatClass +
                    ')';

                selectedSeatsDisplay.appendChild(
                    badge
                );

            });

        }


        generatePassengerForms();

    }


    /* =========================
       PASSENGER FORMS
    ========================= */

    function generatePassengerForms() {

        passengerContainer.innerHTML = "";

        selectedSeats.forEach(function (item, index) {

            const passengerNumber =
                index + 1;

            const card =
                document.createElement("div");

            card.className =
                "passenger-card";


            card.innerHTML = `

                <div class="passenger-header">

                    <h2>
                        <i class="fa-solid fa-user"></i>
                        Passenger ${passengerNumber}
                    </h2>

                    <span>
                        Seat: ${item.seat}
                    </span>

                </div>


                <div class="passenger-grid">


                    <div class="input-group">

                        <label>
                            Passenger Name
                        </label>

                        <input
                            type="text"
                            class="passenger-name"
                            data-index="${index}"
                            placeholder="Enter passenger name"
                            value="${escapeHTML(item.name || "")}"
                            required
                        >

                    </div>


                    <div class="input-group">

                        <label>
                            Age
                        </label>

                        <input
                            type="number"
                            class="passenger-age"
                            data-index="${index}"
                            min="1"
                            max="120"
                            placeholder="Enter age"
                            value="${item.age || ""}"
                            required
                        >

                    </div>


                    <div class="input-group">

                        <label>
                            Gender
                        </label>

                        <select
                            class="passenger-gender"
                            data-index="${index}"
                            required
                        >

                            <option value="">
                                Select Gender
                            </option>

                            <option value="Male"
                                ${item.gender === "Male" ? "selected" : ""}>
                                Male
                            </option>

                            <option value="Female"
                                ${item.gender === "Female" ? "selected" : ""}>
                                Female
                            </option>

                            <option value="Other"
                                ${item.gender === "Other" ? "selected" : ""}>
                                Other
                            </option>

                        </select>

                    </div>


                    <div class="input-group">

                        <label>
                            Mobile
                        </label>

                        <input
                            type="tel"
                            class="passenger-mobile"
                            data-index="${index}"
                            maxlength="15"
                            placeholder="Enter mobile number"
                            value="${escapeHTML(item.mobile || "")}"
                            required
                        >

                    </div>


                    <div class="input-group">

                        <label>
                            Email
                        </label>

                        <input
                            type="email"
                            class="passenger-email"
                            data-index="${index}"
                            placeholder="Enter email"
                            value="${escapeHTML(item.email || "")}"
                            required
                        >

                    </div>


                    <div class="input-group">

                        <label>
                            Nationality
                        </label>

                        <input
                            type="text"
                            class="passenger-nationality"
                            data-index="${index}"
                            placeholder="Enter nationality"
                            value="${escapeHTML(item.nationality || "")}"
                            required
                        >

                    </div>


                </div>

            `;

            passengerContainer.appendChild(card);

        });


        attachPassengerEvents();

    }


    /* =========================
       PASSENGER EVENTS
    ========================= */

    function attachPassengerEvents() {

        document
            .querySelectorAll(".passenger-name")
            .forEach(function (input) {

                input.addEventListener(
                    "input",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].name =
                            this.value;

                    }
                );

            });


        document
            .querySelectorAll(".passenger-age")
            .forEach(function (input) {

                input.addEventListener(
                    "input",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].age =
                            this.value;

                    }
                );

            });


        document
            .querySelectorAll(".passenger-gender")
            .forEach(function (select) {

                select.addEventListener(
                    "change",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].gender =
                            this.value;


                        updateSeatGenderColor(
                            selectedSeats[index].seat,
                            this.value
                        );

                    }
                );

            });


        document
            .querySelectorAll(".passenger-mobile")
            .forEach(function (input) {

                input.addEventListener(
                    "input",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].mobile =
                            this.value;

                    }
                );

            });


        document
            .querySelectorAll(".passenger-email")
            .forEach(function (input) {

                input.addEventListener(
                    "input",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].email =
                            this.value;

                    }
                );

            });


        document
            .querySelectorAll(".passenger-nationality")
            .forEach(function (input) {

                input.addEventListener(
                    "input",
                    function () {

                        const index =
                            parseInt(
                                this.dataset.index
                            );

                        selectedSeats[index].nationality =
                            this.value;

                    }
                );

            });

    }


    /* =========================
       GENDER SEAT COLOR
    ========================= */

    function updateSeatGenderColor(
        seatNo,
        gender
    ) {

        const seat =
            document.querySelector(
                '.seat[data-seat="' +
                CSS.escape(seatNo) +
                '"]'
            );

        if (!seat) {
            return;
        }


        seat.classList.remove(
            "male-selected",
            "female-selected"
        );


        if (gender === "Male") {

            seat.classList.add(
                "male-selected"
            );

        }

        else if (gender === "Female") {

            seat.classList.add(
                "female-selected"
            );

        }

    }


    /* =========================
       FORM SUBMIT
    ========================= */

    seatForm.addEventListener(
        "submit",
        function (event) {

            if (selectedSeats.length === 0) {

                event.preventDefault();

                alert(
                    "Please select at least one seat."
                );

                return;

            }


            /* Validate every passenger */

            for (
                let i = 0;
                i < selectedSeats.length;
                i++
            ) {

                const passenger =
                    selectedSeats[i];


                if (
                    !passenger.name ||
                    !passenger.age ||
                    !passenger.gender ||
                    !passenger.mobile ||
                    !passenger.email ||
                    !passenger.nationality
                ) {

                    event.preventDefault();

                    alert(
                        "Please enter complete details for Passenger " +
                        (i + 1) +
                        " (Seat " +
                        passenger.seat +
                        ")."
                    );

                    return;

                }

            }


            /* Send passenger data */

            passengerDataInput.value =
                JSON.stringify(
                    selectedSeats
                );

        }
    );


    /* =========================
       HTML ESCAPE
    ========================= */

    function escapeHTML(value) {

        if (!value) {
            return "";
        }

        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");

    }

});

</script>

</body>
</html>

<?php
$conn->close();
?>