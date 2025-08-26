<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../config.php";

// Handle search
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM donors WHERE blood_group LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM donors";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Donors</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #e91e63;
        }
        .search-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-box input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-box button {
            padding: 8px 16px;
            background-color: #e91e63;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-box button:hover {
            background-color: #c2185b;
        }
        table {
            border-collapse: collapse;
            width: 95%;
            margin: 0 auto 30px auto;
            background-color: #fff;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #e91e63;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .delete-btn, .edit-btn {
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s ease;
            display: inline-block;
            margin: 2px;
        }
        .delete-btn {
            background-color: #f44336;
        }
        .delete-btn:hover {
            background-color: #d32f2f;
        }
        .edit-btn {
            background-color: #4CAF50;
        }
        .edit-btn:hover {
            background-color: #388E3C;
        }
        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            width: 200px;
            margin: 0 auto;
            border-radius: 6px;
            transition: background 0.3s ease;
        }
        .back-btn:hover {
            background-color: #1976D2;
        }
        .flash-message {
            width: 95%;
            margin: 0 auto 20px auto;
            padding: 15px;
            background-color: #e1f5fe;
            color: #0277bd;
            border: 1px solid #81d4fa;
            border-radius: 6px;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Donor List</h2>

<?php
if (isset($_SESSION['flash_message'])) {
    echo "<div class='flash-message'>{$_SESSION['flash_message']}</div>";
    unset($_SESSION['flash_message']);
}
?>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Enter Blood Group (e.g. A+)" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Blood Group</th>
        <th>Age</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Address</th>
        <th>Medical Issues</th>
        <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['donor_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['blood_group']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td><?php echo $row['contact']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['medical_issues']; ?></td>
                <td>
                    <a class="edit-btn" href="edit_donor.php?id=<?php echo $row['donor_id']; ?>">Edit</a>
                    <a class="delete-btn" href="delete_donor.php?id=<?php echo $row['donor_id']; ?>" onclick="return confirm('Are you sure you want to delete this donor?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="9">No donors found for this blood group.</td></tr>
    <?php endif; ?>
</table>

<a class="back-btn" href="dashboard.php">← Back to Dashboard</a>

</body>
</html>
