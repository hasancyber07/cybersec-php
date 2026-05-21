<?php

$logs = file("logs/activity.log", FILE_IGNORE_NEW_LINES);

echo json_encode($logs);