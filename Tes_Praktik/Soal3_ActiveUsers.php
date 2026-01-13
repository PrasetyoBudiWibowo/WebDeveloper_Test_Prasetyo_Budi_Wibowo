<?php

$logs = [
    ["user" => "andi", "action" => "login"],
    ["user" => "budi", "action" => "login"],
    ["user" => "andi", "action" => "logout"],
    ["user" => "citra", "action" => "login"]
];

$activeUsers = [];

foreach ($logs as $log) {
    $user = $log['user'];
    $action = $log['action'];

    if ($action === 'login') {
        $activeUsers[$user] = true;
    } elseif ($action === 'logout') {
        unset($activeUsers[$user]);
    }
}

$activeUsersList = array_keys($activeUsers);

echo "<pre>";
print_r($activeUsersList);
echo "</pre>";
