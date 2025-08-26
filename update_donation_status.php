<?php
session_start();

// ✅ Fix: Match the session check to your working pages
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/db_connect.php';

// ✅ Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['donation_intent_id']) && isset($_POST['action'])) {
        $id = $_POST['donation_intent_id'];
        $action = $_POST['action'];

        // ✅ Only allow approved or rejected
        if (in_array($action, ['approved', 'rejected'])) {
            $stmt = $conn->prepare("UPDATE donation_intents SET status = ? WHERE donation_intent_id = ?");
            $stmt->bind_param("si", $action, $id);

            if ($stmt->execute()) {
                // ✅ Redirect to donations page
                header("Location: manage_donations.php");
                exit;
            } else {
                echo "<script>alert('Error updating donation status.'); window.location.href='manage_donations.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid action provided.'); window.location.href='manage_donations.php';</script>";
        }
    } else {
        echo "<script>alert('Missing data.'); window.location.href='manage_donations.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request method.'); window.location.href='manage_donations.php';</script>";
}

exit;
?>
