<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../config.php";

// Check if ID is set and numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM donors WHERE donor_id = $id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['flash_message'] = "Donor deleted successfully.";
    } else {
        $_SESSION['flash_message'] = "Error deleting donor: " . $conn->error;
    }
} else {
    $_SESSION['flash_message'] = "Invalid donor ID.";
}

header("Location: manage_donors.php");
exit();
?>
