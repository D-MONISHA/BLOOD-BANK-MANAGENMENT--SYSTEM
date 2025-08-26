<?php
include('../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $hospital = $_POST['hospital'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $units = $_POST['units'];

    // Default notification
    $notification = "Your blood request has been submitted and is pending approval.";

    // 1. Insert recipient details
    $recipient_sql = "INSERT INTO recipients (name, gender, hospital, age, blood_group, contact, address, notification)
                      VALUES ('$name', '$gender', '$hospital', '$age', '$blood_group', '$contact', '$address', '$notification')";

    if (mysqli_query($conn, $recipient_sql)) {
        $recipient_id = mysqli_insert_id($conn);

        // 2. Create a new blood request
        $request_sql = "INSERT INTO blood_requests (recipient_id, blood_group, units, status)
                        VALUES ('$recipient_id', '$blood_group', '$units', 'Pending')";

        if (mysqli_query($conn, $request_sql)) {
            $message = "<p style='color:green; font-weight:bold;'>✅ Recipient registered and blood request submitted successfully!</p>";
        } else {
            $message = "<p style='color:red;'>❌ Error submitting blood request: " . mysqli_error($conn) . "</p>";
        }
    } else {
        $message = "<p style='color:red;'>❌ Error registering recipient: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recipient Registration + Blood Request</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        form {
            background: white;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            color: #e6005c;
            margin-bottom: 15px;
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        input[type="submit"], .back-btn {
            background: #e6005c;
            color: white;
            border: none;
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
            transition: 0.3s;
        }
        input[type="submit"]:hover, .back-btn:hover {
            background: #cc0052;
        }
        .back-btn {
            text-align: center;
            display: inline-block;
            text-decoration: none;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <?php if (isset($message)) echo $message; ?>

    <h2>Register Recipient & Request Blood</h2>
    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">--Select--</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Hospital Name:</label>
        <input type="text" name="hospital" required>

        <label>Age:</label>
        <input type="number" name="age" required>

        <label>Blood Group:</label>
        <select name="blood_group" required>
            <option value="">--Select--</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select>

        <label>Contact Number:</label>
        <input type="text" name="contact" required>

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <label>Required Units (ml):</label>
        <input type="number" name="units" required>

        <input type="submit" value="Submit Blood Request">
    </form>

    <a href="../public/index.html" class="back-btn">Back to Home</a>

</body>
</html>
