<?php
include "../config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = "";

// Fetch existing donor data
$sql = "SELECT * FROM donors WHERE donor_id = $id";
$result = $conn->query($sql);
$donor = $result->fetch_assoc();

if (!$donor) {
    die("Donor not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $medical_issues = $conn->real_escape_string($_POST['medical_issues']);

    $update_sql = "UPDATE donors SET contact='$contact', email='$email', address='$address', medical_issues='$medical_issues' WHERE donor_id=$id";

    if ($conn->query($update_sql) === TRUE) {
        $success = "<div class='success-message'>Donor details updated successfully.</div>";
        $result = $conn->query($sql);
        $donor = $result->fetch_assoc();
    } else {
        $success = "<div class='error-message'>Error updating record: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Donor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e3f2fd;
            padding: 20px;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 0 auto;
        }
        input, textarea {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #2196F3;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }
        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            width: 200px;
            margin: 30px auto 0 auto;
            border-radius: 6px;
            transition: background 0.3s ease;
        }
        .back-btn:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

<h2>Edit Donor Information</h2>
<?php echo $success; ?>
<form method="POST">
    <label>Contact</label>
    <input type="text" name="contact" value="<?php echo htmlspecialchars($donor['contact']); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($donor['email']); ?>">

    <label>Address</label>
    <textarea name="address" required><?php echo htmlspecialchars($donor['address']); ?></textarea>

    <label>Medical Issues</label>
    <textarea name="medical_issues"><?php echo htmlspecialchars($donor['medical_issues']); ?></textarea>

    <button type="submit">Update Donor</button>
</form>

<a class="back-btn" href="manage_donors.php">← Back to Donor List</a>

</body>
</html>
