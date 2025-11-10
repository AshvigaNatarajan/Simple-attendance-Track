<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$dateFilter = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');

$query = "
    SELECT e.name, 
           IFNULL(a.status, 'Not Marked') as status 
    FROM employees e 
    LEFT JOIN attendance a 
    ON e.id = a.emp_id AND a.date = '$dateFilter'
    ORDER BY e.id
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial; background-color: #f0f2f5; }
        .container {
            width: 80%; margin: 40px auto; background: white;
            padding: 20px; border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td {
            padding: 10px; border: 1px solid #ddd;
            text-align: center;
        }
        th { background-color: #007bff; color: white; }
        button, input[type="date"] {
            padding: 8px 15px;
            border-radius: 5px; border: none;
        }
        input[type="date"] { border: 1px solid #ccc; }
        .btn { background: #74e88fff; color: white; }
        .back { background: #6c757d; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; }
        .logout { float: right; background: #dc3545; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h2>Attendance Report</h2>
    <p>Welcome, <b><?php echo $_SESSION['username']; ?></b>
        <a href="logout.php"><button class="logout">Logout</button></a>
    </p>

    <form method="post">
        <label><b>Select Date:</b></label>
        <input type="date" name="date" value="<?php echo $dateFilter; ?>" required>
        <button type="submit" class="btn">View Report</button>
        <a href="home.php" class="back">← Back to Dashboard</a>
    </form>

    <table>
        <tr>
            <th>Employee Name</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
