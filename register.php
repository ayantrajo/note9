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

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $address = $conn->real_escape_string($_POST['address']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);

    if (empty($first_name) || empty($last_name) || empty($username) || empty($password) || empty($address) || empty($email) || empty($phone)) {
        $error = "All fields are required!";
    } else {
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (first_name, last_name, username, password, address, email, phone) 
                    VALUES ('$first_name', '$last_name', '$username', '$password_hashed', '$address', '$email', '$phone')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registration successful!'); window.location='signin.php';</script>";
            } else {
                $error = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="register.css">
    <title>NoteIt! - Register</title>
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
        <div class="register-container">
            <div class="register-box">
                <h2>Create Your Account</h2>
                <p>Fill in the details to get started with NoteIt!</p>
                <form action="register.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="first_name" placeholder="First Name" />
                    </div>
                    <div class="input-group">
                        <input type="text" name="last_name" placeholder="Last Name" />
                    </div>
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" />
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" />
                    </div>
                    <div class="input-group">
                        <input type="text" name="address" placeholder="Address" />
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email" />
                    </div>
                    <div class="input-group">
                        <input type="text" name="phone" placeholder="Mobile Phone" />
                    </div>
                    <button type="submit" class="btn">REGISTER</button>
                </form>

                <?php if ($error): ?>
                    <div class="error-message">
                        <p><?= $error ?></p>
                    </div>
                <?php endif; ?>

                <div class="signin-cta">
                    <p>Already have an account? <a href="signin.php">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>