<?php
session_start();
include 'config/db.php';

$message = "";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $message = "<div class='error'>All fields are required.</div>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<div class='error'>Invalid email address.</div>";

    } else {

        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = htmlspecialchars($user['username']);

                $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $update->bind_param("i", $user['id']);
                $update->execute();

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "<div class='error'>Incorrect password.</div>";

            }

        } else {

            $message = "<div class='error'>Account not found.</div>";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | SecureAuth</title>

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container">

<div class="logo">
<i class="bi bi-shield-lock-fill"></i>
SecureAuth
</div>

<p class="subtitle">

Login to continue

</p>

<?php
if(isset($_GET['registered'])){
    echo "<div class='success'>Registration Successful! Please Login.</div>";
}
?>

<?= $message ?>

<form method="POST">

<div class="input-group">

<label>Email</label>

<input
type="email"
name="email"
placeholder="Enter Email"
required>

</div>

<div class="input-group">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

</div>

<button class="btn" type="submit">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

<div class="bottom-text">

Don't have an account?

<a href="register.php">

Register

</a>

</div>

</div>

</body>

</html>