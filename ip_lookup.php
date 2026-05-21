<?php

$ip = $_GET['ip'];

if (!$ip) {
    echo json_encode(["error" => "No IP"]);
    exit();
}

$url = "http://ip-api.com/json/$ip";
$data = file_get_contents($url);

file_put_contents("logs/activity.log", $ip . "\n", FILE_APPEND);

echo $data;