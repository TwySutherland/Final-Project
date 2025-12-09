<?php
include 'includes/functions.php';
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }

$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Profile – CampEase</title>
<link rel="stylesheet" href="css/main.css">
</head>

<body>

<header class="site-header">
    <div style="display:flex;align-items:center;gap:15px;">
        <img src="images/logo.png" class="logo">
        <h2>CampEase</h2>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="signup.php">Sign Up</a>
        <a href="login.php">Login</a>
        <a href="membership.php">Memberships</a>
        <a href="members_area.php">Members Area</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="hero" style="background-image:url('images/hero_nature_water.png');">
    <h1>Your Profile</h1>
</div>

<div class="container">

<h1>Account Details</h1>

<p><strong>Name:</strong> <?php echo htmlspecialchars($user["name"]); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
