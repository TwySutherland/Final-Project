<?php
include 'includes/functions.php';
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }

$pdo = get_pdo();
$camps = $pdo->query("SELECT * FROM camps ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Members Area – CampEase</title>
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
    <h1>Your Exclusive Camps</h1>
</div>

<div class="container">

<h1>Welcome Back, <?php echo htmlspecialchars($_SESSION["user"]["name"]); ?>!</h1>

<p>Below are the latest exclusive camps available only to CampEase members.</p>

<?php foreach($camps as $camp): ?>
<div class="camp-card">
    <h3><?php echo htmlspecialchars($camp["name"]); ?></h3>
    <p><?php echo htmlspecialchars($camp["description"]); ?></p>
</div>
<?php endforeach; ?>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
