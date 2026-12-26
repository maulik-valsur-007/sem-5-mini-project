<?php
session_start();
include "../backend/config.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: flights.php");
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM flights WHERE id='$id'";

if($conn->query($sql)){
    header("Location: flights.php");
    exit();
}else{
    echo "Error: " . $conn->error;
}

$conn->close();
?>