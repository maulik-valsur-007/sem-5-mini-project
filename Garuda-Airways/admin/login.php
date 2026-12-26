<?php
session_start();
include "../backend/config.php";

if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $admin = $result->fetch_assoc();

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: dashboard.php");
        exit();

    }else{

        $error = "Invalid Username or Password";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | Garuda Airways</title>

<link rel="stylesheet" href="login.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="login-page">

    <div class="login-card">

        <!-- Logo -->
        <div class="logo-box">
            <i class="fa-solid fa-plane"></i>
        </div>

        <h1>Garuda Airways</h1>

        <p class="login-subtitle">
            Administration Panel
        </p>

        <div class="title-line"></div>

        <h2>Admin Login</h2>

        <?php if($error != ""){ ?>

            <div class="error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <!-- Username -->
            <div class="input-box">

                <label>Username</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Enter Admin Username"
                        required
                    >

                </div>

            </div>

            <!-- Password -->
            <div class="input-box">

                <label>Password</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter Password"
                        required
                    >

                </div>

            </div>

            <!-- Login Button -->
            <button
                type="submit"
                name="login"
                class="login-btn">

                <i class="fa-solid fa-right-to-bracket"></i>

                Login to Admin Panel

            </button>

        </form>

        <div class="back-home">

            <a href="../index.html">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Website

            </a>

        </div>

    </div>

</div>

</body>
</html>