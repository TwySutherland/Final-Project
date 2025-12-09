<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Payment – CampEase</title>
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
    <h1>Secure Your Membership</h1>
</div>

<div class="container">

<h1>Payment</h1>

<p>Select your membership plan and complete your enrollment.</p>

<form action="confirmation.php" method="post">
<label>Select Plan:</label>
<select name="plan">
    <option value="Basic">Basic – Free</option>
    <option value="Premium">Premium – $9/month</option>
    <option value="Elite">Elite – $29/month</option>
</select>

<button type="submit">Confirm Membership</button>
</form>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
