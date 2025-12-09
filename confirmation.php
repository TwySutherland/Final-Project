<?php
$plan = $_POST["plan"] ?? "Unknown";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Confirmation – CampEase</title>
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
    <h1>Membership Confirmed</h1>
</div>

<div class="container">

<h1>Thank You!</h1>

<p>Your membership plan:</p>
<h2><?php echo htmlspecialchars($plan); ?></h2>

<p>Welcome to CampEase — your adventure starts now!</p>

<a href="members_area.php"><button>Go to Members Area</button></a>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
