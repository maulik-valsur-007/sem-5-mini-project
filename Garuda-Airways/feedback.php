<?php
session_start();

$userName = "";
$userEmail = "";

if (isset($_SESSION['user'])) {
    $userName = $_SESSION['user']['fullname'] ?? "";
    $userEmail = $_SESSION['user']['email'] ?? "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Garuda Airways</title>

    <link rel="stylesheet" href="assets/css/feedback.css">
</head>

<body>

<div class="feedback-container">

    <div class="feedback-card">

        <div class="feedback-header">
            <h1>Share Your Feedback</h1>
            <p>We would love to hear about your experience with Garuda Airways.</p>
        </div>

        <form action="backend/feedback.php" method="POST">

            <div class="input-group">
                <label>Full Name</label>
                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($userName); ?>"
                    placeholder="Enter your full name"
                    required
                >
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($userEmail); ?>"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="input-group">
                <label>Rating</label>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5">★★★★★ - Excellent</option>
                    <option value="4">★★★★ - Very Good</option>
                    <option value="3">★★★ - Good</option>
                    <option value="2">★★ - Average</option>
                    <option value="1">★ - Poor</option>
                </select>
            </div>

            <div class="input-group">
                <label>Your Feedback</label>

                <textarea
                    name="message"
                    rows="5"
                    placeholder="Write your feedback or suggestion..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="submit-btn">
                Submit Feedback
            </button>

        </form>

    </div>

</div>

</body>
</html>