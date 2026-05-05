<?php
session_start(); 

include('includes/db.php');
include('includes/auth.php');

// validate ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

$check = $conn->prepare("SELECT id FROM events WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    die("Event not found");
}

$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: dashboard.php?success=deleted");
    exit();
} else {
    echo "Error deleting event";
}
?>