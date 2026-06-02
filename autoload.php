<?php

require_once __DIR__ . "/../Wall/autoload.php";
require_once __DIR__ . "/../Catcher/autoload.php";
require_once __DIR__ . "/../CacheMore/autoload.php";
require_once __DIR__ . "/../TurnsTile/vendor/autoload.php";

spl_autoload_register(function(string $class) {
    $names = explode("\\", $class, 2);
    if (count($names) !== 2 || $names[0] !== "ChallengeCloudflare") {
        return;
    }
    $class = $names[1];
    unset($names);
    require_once __DIR__ . "/" . $class . ".php";
});
