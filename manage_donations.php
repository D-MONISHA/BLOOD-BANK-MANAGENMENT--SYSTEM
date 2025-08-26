<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location:login.php");
    exit();
}

include('../config.php');

// Handle approve / reject logic same as before
if (isset($_POST['approve'])) {
    $donation_intent_id = $_POST['donation_intent_id'];

    $stmt = $conn->prepare("SELECT di.donor_id, di.hospital_name, di.area, d.blood_group 
                            FROM donation_intents di
                            JOIN donors d ON di.donor_id = d.donor_id 
                            WHERE di.donation_intent_id = ?");
    $stmt->bind_param("i", $donation_intent_id);
    $stmt->execute();
    $donor_details = $stmt->get_result()->fetch_assoc();

    if ($donor_details) {
        $insert_stmt = $conn->prepare("INSERT INTO donations (donor_id, hospital_name, area) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("iss", $donor_details['donor_id'], $donor_details['hospital_name'], $donor_details['area']);
        $insert_stmt->execute();

        $check_inventory = $conn->prepare("SELECT units_available FROM blood_inventory WHERE blood_group = ?");
        $check_inventory->bind_param("s", $donor_details['blood_group']);
        $check_inventory->execute();
        $inventory_result = $check_inventory->get_result();

        if ($inventory_result->num_rows > 0) {
            $update_inv = $conn->prepare("UPDATE blood_inventory SET units_available = units_available + 1 WHERE blood_group = ?");
            $update_inv->bind_param("s", $donor_details['blood_group']);
            $update_inv->execute();
        } else {
            $insert_inv = $conn->prepare("INSERT INTO blood_inventory (blood_group, units_available) VALUES (?, 1)");
            $insert_inv->bind_param("s", $donor_details['blood_group']);
            $insert_inv->execute();
        }

        $update_status = $conn->prepare("UPDATE donation_intents SET status = 'approved' WHERE donation_intent_id = ?");
        $update_status->bind_param("i", $donation_intent_id);
        $update_status->execute();

        echo "<script>alert('Donation approved and inventory updated successfully.'); window.location.href='manage_donations.php';</script>";
    } else {
        echo "<script>alert('Error: Donor information not found.');</script>";
    }
}

if (isset($_POST['reject'])) {
    $donation_intent_id = $_POST['donation_intent_id'];
    $update_status = $conn->prepare("UPDATE donation_intents SET status = 'rejected' WHERE donation_intent_id = ?");
    $update_status->bind_param("i", $donation_intent_id);
    $update_status->execute();

    echo "<script>alert('Donation rejected.'); window.location.href='manage_donations.php';</script>";
}

// Filters from GET params
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$hospital_filter = isset($_GET['hospital']) ? trim($_GET['hospital']) : '';
$area_filter = isset($_GET['area']) ? trim($_GET['area']) : '';
$donor_name_filter = isset($_GET['donor_name']) ? trim($_GET['donor_name']) : '';

// Build SQL with filters
$sql = "SELECT di.*, d.blood_group, d.name AS donor_name 
        FROM donation_intents di 
        JOIN donors d ON di.donor_id = d.donor_id";

$conditions = [];
$params = [];
$param_types = "";

// Status
if ($status_filter !== 'all') {
    $conditions[] = "di.status = ?";
    $params[] = $status_filter;
    $param_types .= "s";
}

// Hospital (LIKE)
if ($hospital_filter !== '') {
    $conditions[] = "di.hospital_name LIKE ?";
    $params[] = "%$hospital_filter%";
    $param_types .= "s";
}

// Area (LIKE)
if ($area_filter !== '') {
    $conditions[] = "di.area LIKE ?";
    $params[] = "%$area_filter%";
    $param_types .= "s";
}

// Donor Name (LIKE)
if ($donor_name_filter !== '') {
    $conditions[] = "d.name LIKE ?";
    $params[] = "%$donor_name_filter%";
    $param_types .= "s";
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY di.submission_date DESC";

$stmt = $conn->prepare($sql);

if ($param_types !== '') {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Donation Intents</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #fafafa; }
        h2 { text-align: center; margin-top: 30px; }
        form.filter-form {
            width: 90%;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        form.filter-form input[type="text"], form.filter-form select {
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            min-width: 150px;
        }
        form.filter-form button {
            padding: 8px 16px;
            background-color: #b30000;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        table {
            width: 90%;
            margin: 0 auto 40px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            background: white;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #b30000;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        form.action-form {
            display: inline;
        }
        button[name="approve"] {
            background-color: #28a745;
            color: white;
            margin-right: 6px;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button[name="reject"] {
            background-color: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .back-button {
            text-align: center;
            margin-bottom: 30px;
        }
        .back-button a button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Manage Donation Intents</h2>

<form method="GET" class="filter-form" action="manage_donations.php">
    <select name="status">
        <option value="all" <?= $status_filter === 'all' ? 'selected' : '' ?>>All Statuses</option>
        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $status_filter === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $status_filter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>
    <input type="text" name="hospital" placeholder="Hospital" value="<?= htmlspecialchars($hospital_filter) ?>" />
    <input type="text" name="area" placeholder="Area" value="<?= htmlspecialchars($area_filter) ?>" />
    <input type="text" name="donor_name" placeholder="Donor Name" value="<?= htmlspecialchars($donor_name_filter) ?>" />
    <button type="submit">Filter</button>
</form>

<table>
    <thead>
        <tr>
            <th>Donor ID</th>
            <th>Donor Name</th>
            <th>Hospital</th>
            <th>Area</th>
            <th>Submitted On</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="7">No donation intents found.</td></tr>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['donor_id']) ?></td>
            <td><?= htmlspecialchars($row['donor_name']) ?></td>
            <td><?= htmlspecialchars($row['hospital_name']) ?></td>
            <td><?= htmlspecialchars($row['area']) ?></td>
            <td><?= htmlspecialchars($row['submission_date']) ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td>
                <?php if ($row['status'] === 'pending'): ?>
                    <form method="POST" class="action-form">
                        <input type="hidden" name="donation_intent_id" value="<?= $row['donation_intent_id'] ?>" />
                        <button type="submit" name="approve">Approve</button>
                    </form>
                    <form method="POST" class="action-form">
                        <input type="hidden" name="donation_intent_id" value="<?= $row['donation_intent_id'] ?>" />
                        <button type="submit" name="reject">Reject</button>
                    </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>

<div class="back-button">
    <a href="../admin/dashboard.php">
        <button>⬅️ Back to Dashboard</button>
    </a>
</div>

</body>
</html>
