<?php
$servername = "sql203.infinityfree.com";
$username   = "username";
$password   = "password"; // <-- I'm hiding mine, but please fill out your DB username and password.
$dbname     = "if0_42449023_mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}
?>
