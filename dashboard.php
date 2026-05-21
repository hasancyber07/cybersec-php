<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>📊 Dashboard</h1>

    <button onclick="lookupIP()" class="btn">IP Lookup</button>
    <button onclick="passwordCheck()" class="btn">Password Check</button>

    <a href="logout.php" class="btn">Logout</a>

    <div id="result"></div>
</div>
<h3>🔐 Hash Generator</h3>

<input type="text" id="hashInput" placeholder="Enter text">
<button onclick="generateHash()" class="btn">Generate</button>

<p id="hashResult"></p>
<h3>📜 Logs</h3>
<button onclick="loadLogs()" class="btn">Load Logs</button>

<ul id="logs"></ul>
<h3>💀 Terminal</h3>

<div id="terminalOutput" style="background:black;color:lime;padding:10px;height:200px;overflow:auto;"></div>

<input type="text" id="terminalInput" placeholder="Type command..." style="width:100%;">

<script src="assets/script.js"></script>

</body>
</html>