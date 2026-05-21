<?php
session_start();

// fake stored hash (normalda DB-də olar)
$stored_hash = password_hash("1234", PASSWORD_BCRYPT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user == "admin" && password_verify($pass, $stored_hash)) {
        $_SESSION["user"] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Login failed ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>Login</h1>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"><br><br>
        <input type="password" name="password" placeholder="Password"><br><br>
        <button class="btn">Login</button>
    </form>

</div>

</body>
</html>