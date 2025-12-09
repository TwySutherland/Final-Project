<?php include 'includes/functions.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Memberships – CampEase</title>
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
    <h1>Membership Options</h1>
</div>

<div class="container">

<h1>Select Your Plan</h1>

<div class="membership-card">
    <h3>Basic – Free</h3>
    <p>Access to newsletters and free guides.</p>
</div>

<div class="membership-card">
    <h3>Premium – $9/month</h3>
    <p>Full access to trip guides and campsite reviews.</p>
</div>

<div class="membership-card">
    <h3>Elite – $29/month</h3>
    <p>Exclusive VIP trips and premium campsite availability.</p>
</div>

<p><a href="payment.php"><button>Continue to Payment</button></a></p>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
