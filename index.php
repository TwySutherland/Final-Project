<?php
include 'includes/functions.php';
$user = isset($_SESSION['user']) ? $_SESSION['user']['name'] : 'Guest';
$activities = array('Hiking', 'Fishing', 'Kayaking', 'Stargazing', 'Birdwatching');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CampEase Club</title>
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
    <h1>Discover the Outdoors with CampEase</h1>
</div>

<div class="container">

<h1>Welcome, <?php echo htmlspecialchars($user); ?>!</h1>

<p>CampEase invites you to explore the world through nature. Whether you're experienced or brand new to camping, we provide tools, guides, and community-driven support to help you thrive in outdoor adventures.</p>

<p>Our community is centered around connecting people with safe, sustainable, and unforgettable outdoor experiences. As a member, you gain access to private camp listings, exclusive events, and discounts on premium trips.</p>

<p>Browse through featured outdoor activities below and discover what your next adventure could include.</p>

<h2>Featured Activities</h2>

<ul>
<?php foreach($activities as $a): ?>
    <li><?php echo htmlspecialchars($a); ?></li>
<?php endforeach; ?>
</ul>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
