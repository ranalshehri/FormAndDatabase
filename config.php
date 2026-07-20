<?php
$servername = "sql203.infinityfree.com";
$username   = "if0_42449023";
$password   = "password"; <-- // whatever pass you choose! I'm hiding mine though.
$dbname     = "if0_42449023_mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}
?>
