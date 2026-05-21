<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CyberSec Toolkit</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>🔐 CyberSec Toolkit (PHP)</h1>
    <a href="login.php" class="btn">Login</a>
</div>

</body>
</html>