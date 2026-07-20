<?php
header('Content-Type: application/json');
require 'config.php';

$action = $_GET['action'] ?? '';

// ---- LIST all records ----
if ($action === 'list') {
    $sql = "SELECT id, name, age, status FROM EST ORDER BY id DESC";
    $result = $conn->query($sql);

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

// ---- ADD a new record ----
if ($action === 'add') {
    $name = trim($_GET['name'] ?? '');
    $age  = trim($_GET['age'] ?? '');

    if ($name === '' || $age === '') {
        echo json_encode(["error" => "Missing name or age"]);
        exit;
    }

    // id is left out - auto-increment handles it
    $stmt = $conn->prepare("INSERT INTO EST (name, age, status) VALUES (?, ?, 0)");
    $stmt->bind_param("si", $name, $age);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// ---- TOGGLE status (0 -> 1 or 1 -> 0) ----
if ($action === 'toggle') {
    $id = $_GET['id'] ?? '';

    if ($id === '') {
        echo json_encode(["error" => "Missing id"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE EST SET status = 1 - status WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }
    $stmt->close();
    exit;
}

echo json_encode(["error" => "Unknown action"]);
$conn->close();
?>