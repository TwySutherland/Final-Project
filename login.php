<?php
include 'includes/functions.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = sanitize($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $user = get_user_db($email);
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user;
        header("Location: members_area.php");
        exit;
    } else {
        $message = "Incorrect email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login – CampEase</title>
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
    <h1>Welcome Back</h1>
</div>

<div class="container">

<h1>Login</h1>

<?php if($message): ?>
<p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post">
<label>Email:</label>
<input type="email" name="email">

<label>Password:</label>
<input type="password" name="password">

<button type="submit">Login</button>
</form>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
