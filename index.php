<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Tracker</title>
    <style>
        body { 
            font-family: Arial; background-color: #a2fcdaff;background-size:100%;background-repeat:no-repeat; }
        .login-container {
            width: 400px; margin: 100px auto; padding: 20px;
            background: white; border-radius: 10px; box-shadow: 0 0 10px gray;
        }
        input[type="text"], input[type="password"] {
            width: 90%; padding: 12px; margin-bottom: 8px;
        }
        button {
            width: 100%; padding: 10px; background: #3d15ccff;
            color: white; border: none; border-radius: 5px;
        }
        .error { color: red; }
    </style>
</head>
<body style="background-image:url('https://images.pexels.com/photos/380768/pexels-photo-380768.jpeg?cs=srgb&dl=pexels-seven11nash-380768.jpg&fm=jpg');">
    
<div class="login-container">
    <h2 style="text-align:center;color:red;">Admin Login</h2><br>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
