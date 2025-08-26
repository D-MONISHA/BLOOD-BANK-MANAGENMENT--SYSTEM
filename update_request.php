<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../config.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE blood_requests SET status='$status' WHERE request_id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_requests.php");
    } else {
        echo "Error updating request: " . $conn->error;
    }
}
?>
