<?php
include 'includes/functions.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = sanitize($_POST["name"] ?? "");
    $email = sanitize($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($name) || empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } elseif (user_exists_db($email)) {
        $message = "This email is already registered.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        save_user_db(["name"=>$name,"email"=>$email,"password"=>$hashed]);
        $_SESSION["user"] = ["name"=>$name,"email"=>$email];
        header("Location: members_area.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Sign Up – CampEase</title>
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
    <h1>Create Your CampEase Account</h1>
</div>

<div class="container">

<h1>Sign Up</h1>

<?php if($message): ?>
<p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post">
<label>Name:</label>
<input type="text" name="name">

<label>Email:</label>
<input type="email" name="email">

<label>Password:</label>
<input type="password" name="password">

<button type="submit">Create Account</button>
</form>

</div>

<footer>
    CampEase © <?php echo date("Y"); ?> — Explore More. Camp Better.
</footer>

</body>
</html>
