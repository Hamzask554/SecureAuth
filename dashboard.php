<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | SecureAuth</title>

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container dashboard">

<div class="logo">
<i class="bi bi-shield-lock-fill"></i>
SecureAuth
</div>

<p class="subtitle">
Secure Web Application
</p>

<h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

<br>

<p>
You have successfully logged in.
</p>

<br>

<p>
<b>Security Features Implemented</b>
</p>

<br>

<p>✔ Input Validation</p>
<p>✔ Password Hashing</p>
<p>✔ SQL Injection Protection</p>
<p>✔ XSS Protection</p>
<p>✔ Secure Sessions</p>

<br>

<a href="logout.php" class="logout-btn">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</body>

</html>