<?php

session_start();

header("Content-Type: application/json");

include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit();
}


$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");


if ($email === "" || $password === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please enter email and password."
    ]);

    exit();
}


$stmt = $conn->prepare(
    "SELECT id, fullname, password
     FROM users
     WHERE email = ?"
);


$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();


    if (password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["id"];

        $_SESSION["fullname"] = $user["fullname"];


        echo json_encode([
            "success" => true
        ]);

        exit();

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Incorrect password."
        ]);

        exit();
    }

}


echo json_encode([
    "success" => false,
    "message" => "Email not found."
]);

exit();

?>