<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit_attendance'])) {
    $date = date('Y-m-d');
    foreach ($_POST['status'] as $emp_id => $status) {
        $check = $conn->query("SELECT * FROM attendance WHERE emp_id='$emp_id' AND date='$date'");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO attendance (emp_id, date, status) VALUES ('$emp_id', '$date', '$status')");
        } else {
            $conn->query("UPDATE attendance SET status='$status' WHERE emp_id='$emp_id' AND date='$date'");
        }
    }
    echo "<script>alert('Attendance Updated Successfully!');</script>";
}

$employees = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Tracker</title>
    <style>
        body { 
            font-family: Arial; background-color: #6085bdff; 
        }
        .container { 
            width: 80%; margin: 40px auto; background: white; padding: 20px; border-radius: 20px; box-shadow: 0 0 20px gray;
         }
        table { 
            width: 100%; border-collapse: collapse; 
        }
        th, td { 
            padding: 10px; border: 1px solid #e6f169ff; text-align: center;
         }
        th { 
            background-color: #9add1dff; color: white; 
        }
        button { 
            background: #29e855ff; color: white; padding: 10px 20px; border: none; border-radius: 5px; 
        }
        .logout { 
            float: right; background: #b32690ff; 
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Attendance Dashboard</h2>
    <p>Welcome, <b><?php echo $_SESSION['username']; ?></b>
        <a href="report.php"><button style="background:#17a2b8;color:yellow;border:none;padding:10px 15px;border-radius:5px;">View Reports</button></a>
        <a href="logout.php"><button class="logout">Logout</button></a>
    </p>

    <form method="post">
        <table>
            <tr>
                <th>Employee Name</th>
                <th>Present</th>
                <th>Absent</th>
            </tr>
            <?php while ($row = $employees->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><input type="radio" name="status[<?php echo $row['id']; ?>]" value="Present" required></td>
                <td><input type="radio" name="status[<?php echo $row['id']; ?>]" value="Absent"></td>
            </tr>
            <?php } ?>
        </table><br>
        
        <button type="submit" name="submit_attendance">Submit</button>
    </form>
</div>
</body>
</html>
