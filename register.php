<?php
include 'config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {

        $message = "<div class='error'>All fields are required.</div>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<div class='error'>Invalid email address.</div>";

    } elseif ($password != $confirm) {

        $message = "<div class='error'>Passwords do not match.</div>";

    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $check->store_result();

        if($check->num_rows>0){

            $message="<div class='error'>Email already exists.</div>";

        }else{

            $hashed=password_hash($password,PASSWORD_DEFAULT);

            $stmt=$conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");

            $stmt->bind_param("sss",$username,$email,$hashed);

            if($stmt->execute()){

                header("Location: login.php?registered=1");
                exit();

            }else{

                $message="<div class='error'>Registration Failed.</div>";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | SecureAuth</title>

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

Create your secure account

</p>

<?= $message ?>

<form method="POST">

<div class="input-group">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

</div>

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

<div class="input-group">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

</div>

<button class="btn" type="submit">

<i class="bi bi-person-plus-fill"></i>

Register

</button>

</form>

<div class="bottom-text">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</div>

</body>

</html>