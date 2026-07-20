<?php
// ---- DB CONFIG (connection only - no queries here!) ----
$servername = "sql203.infinityfree.com";
$username   = "if0_42449023";
$password   = "BRUV09wth";
$dbname     = "if0_42449023_mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}
?>