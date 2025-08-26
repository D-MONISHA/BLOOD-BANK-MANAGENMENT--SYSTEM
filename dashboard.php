<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../config.php";

// Fetch total donors
$donor_query = "SELECT COUNT(*) AS total_donors FROM donors";
$donor_result = $conn->query($donor_query);
$donor_count = $donor_result->fetch_assoc()['total_donors'];

// Fetch total blood requests
$request_query = "SELECT COUNT(*) AS total_requests FROM blood_requests";
$request_result = $conn->query($request_query);
$request_count = $request_result->fetch_assoc()['total_requests'];

// Fetch blood inventory
$inventory_query = "SELECT blood_group, units_available FROM blood_inventory ORDER BY blood_group";
$inventory_result = $conn->query($inventory_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f0;
            padding: 30px;
        }

        h2 {
            color: #b30000;
        }

        .dashboard-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: #fff;
            padding: 20px;
            border-left: 6px solid #d9534f;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            flex: 1;
        }

        .card h3 {
            margin: 0;
            font-size: 22px;
            color: #444;
        }

        .inventory-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        .inventory-table th, .inventory-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .inventory-table th {
            background-color: #b30000;
            color: white;
        }

        nav {
            margin-top: 30px;
        }

        nav a {
            text-decoration: none;
            margin: 10px 15px 10px 0;
            padding: 12px 24px;
            background-color: #d9534f;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        nav a:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>

    <h2>Welcome, Admin</h2>

    <div class="dashboard-stats">
        <div class="card">
            <h3>Total Donors: <?php echo $donor_count; ?></h3>
        </div>
        <div class="card">
            <h3>Total Blood Requests: <?php echo $request_count; ?></h3>
        </div>
    </div>

    <!-- Navigation buttons at the top -->
    <nav>
        <a href="manage_donors.php">🩸 Manage Donors</a>
        <a href="manage_requests.php">📋 Manage Requests</a>
        <a href="manage_donations.php">💉 Manage Donations</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>

    <!-- Blood Inventory Section -->
    <h3>Blood Inventory</h3>
    <table class="inventory-table">
        <tr>
            <th>Blood Group</th>
            <th>Units Available</th>
        </tr>
        <?php while ($row = $inventory_result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['blood_group']); ?></td>
            <td><?php echo htmlspecialchars($row['units_available']); ?></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>
