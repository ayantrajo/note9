<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "noteit_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, trim($user['password']))) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "<script>window.location = 'admin.php';</script>";
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('Username not found!');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoteIt! - Sign In</title>
    <link rel="stylesheet" href="signin.css">
</head>
<body>
    <header>
        <div class="logo">Note<span>It!</span></div>
        <nav class="nav-links">
            <a href="home.php">HOME</a>
            <a href="register.php">REGISTER</a>
            <a href="signin.php">SIGN IN</a>
        </nav>
    </header>

    <div class="content-container">
        <div class="signin-container">
            <div class="signin-box">
                <h2>Welcome Back!</h2>
                <p>Sign in to continue using NoteIt!</p>
                <form action="signin.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" />
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" />
                    </div>
                    <button type="submit" class="btn">Sign In</button>
                </form>
                <div class="register-cta">
                    <p>Don't have an account? <a href="register.php">Register Now</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
