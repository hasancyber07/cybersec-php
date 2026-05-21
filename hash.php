<?php

$text = $_GET['text'];

if (!$text) {
    echo "No input";
    exit();
}

// secure hash
$secure = password_hash($text, PASSWORD_BCRYPT);

echo "Secure Hash (BCRYPT):<br>" . $secure;