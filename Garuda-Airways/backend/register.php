<?php

header("Content-Type: application/json");

include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if(empty($fullname) || empty($email) || empty($password)){
        echo json_encode([
            "success"=>false,
            "message"=>"All fields are required."
        ]);
        exit;
    }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){

        echo json_encode([
            "success"=>false,
            "message"=>"Email already registered."
        ]);

        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(fullname,email,password) VALUES(?,?,?)");

    $stmt->bind_param("sss",$fullname,$email,$hashedPassword);

    if($stmt->execute()){

        echo json_encode([
            "success"=>true,
            "message"=>"Registration Successful"
        ]);

    }else{

        echo json_encode([
            "success"=>false,
            "message"=>"Something went wrong."
        ]);

    }

    $stmt->close();

}

$conn->close();

?>