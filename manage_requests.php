<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../config.php";

// Handle Approve/Reject with inventory check
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    // Fetch the request data
    $get_req = $conn->query("SELECT blood_group, units, recipient_id FROM blood_requests WHERE request_id = $id");
    $req_data = $get_req->fetch_assoc();

    if ($req_data) {
        $group = $req_data['blood_group'];
        $units = $req_data['units'];
        $recipient_id = $req_data['recipient_id'];

        if ($action === 'approve') {
            // Check stock
            $check = $conn->query("SELECT units_available FROM blood_inventory WHERE blood_group = '$group'");
            $stock = $check->fetch_assoc()['units_available'];

            if ($stock >= $units) {
                // Approve and subtract
                $conn->query("UPDATE blood_requests SET status = 'Approved' WHERE request_id = $id");
                $conn->query("UPDATE blood_inventory SET units_available = units_available - $units WHERE blood_group = '$group'");

                // ✅ Set recipient notification
                $conn->query("UPDATE recipients SET notification = 'Your blood request (ID: $id) has been Approved.' WHERE id = $recipient_id");

                echo "<script>alert('Request approved and inventory updated successfully.'); window.location='manage_requests.php';</script>";
            } else {
                echo "<script>alert('Not enough units in stock for $group. Approval denied.'); window.location='manage_requests.php';</script>";
            }
        } elseif ($action === 'reject') {
            $conn->query("UPDATE blood_requests SET status = 'Rejected' WHERE request_id = $id");

            // ✅ Set recipient notification
            $conn->query("UPDATE recipients SET notification = 'Your blood request (ID: $id) has been Rejected.' WHERE id = $recipient_id");

            echo "<script>alert('Request rejected.'); window.location='manage_requests.php';</script>";
        }
    }
}

// Filter logic
$conditions = [];
if (!empty($_GET['blood_group'])) {
    $blood_group = $conn->real_escape_string($_GET['blood_group']);
    $conditions[] = "br.blood_group = '$blood_group'";
}
if (!empty($_GET['status'])) {
    $status = $conn->real_escape_string($_GET['status']);
    $conditions[] = "br.status = '$status'";
}
$where = count($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

$sql = "SELECT br.request_id, r.name, br.blood_group, br.units, br.status, br.request_date
        FROM blood_requests br
        JOIN recipients r ON br.recipient_id = r.id
        $where
        ORDER BY br.request_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blood Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #c62828;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        select {
            padding: 6px 10px;
            margin: 0 10px;
            border-radius: 4px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        .approve {
            background-color: #4CAF50;
        }

        .reject {
            background-color: #f44336;
        }

        .back-btn {
            display: block;
            margin: 25px auto;
            text-align: center;
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            width: fit-content;
        }

        table {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #c62828;
            color: white;
        }
    </style>
</head>
<body>

<h2>Manage Blood Requests</h2>

<!-- 🔍 Filter Form -->
<form method="GET">
    <label>Blood Group:</label>
    <select name="blood_group">
        <option value="">All</option>
        <?php
        $groups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];
        foreach ($groups as $grp) {
            $selected = (isset($_GET['blood_group']) && $_GET['blood_group'] == $grp) ? "selected" : "";
            echo "<option value='$grp' $selected>$grp</option>";
        }
        ?>
    </select>

    <label>Status:</label>
    <select name="status">
        <option value="">All</option>
        <?php
        $statuses = ["Pending", "Approved", "Rejected"];
        foreach ($statuses as $stat) {
            $selected = (isset($_GET['status']) && $_GET['status'] == $stat) ? "selected" : "";
            echo "<option value='$stat' $selected>$stat</option>";
        }
        ?>
    </select>

    <button type="submit" class="btn approve">Filter</button>
</form>

<!-- 🩸 Request Table -->
<table>
    <tr>
        <th>Request ID</th>
        <th>Recipient Name</th>
        <th>Blood Group</th>
        <th>Units</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['request_id']; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= $row['blood_group']; ?></td>
            <td><?= $row['units']; ?></td>
            <td><?= $row['request_date']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <?php if ($row['status'] === 'Pending'): ?>
                    <a href="manage_requests.php?action=approve&id=<?= $row['request_id']; ?>" class="btn approve">Approve</a>
                    <a href="manage_requests.php?action=reject&id=<?= $row['request_id']; ?>" class="btn reject">Reject</a>
                <?php else: ?>
                    <strong><?= $row['status']; ?></strong>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">No blood requests found.</td></tr>
    <?php endif; ?>
</table>

<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html>
