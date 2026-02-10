<?php

declare(strict_types=1);

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

require __DIR__ . "/../vendor/autoload.php";

match($path){
    '/meters' => require __DIR__ . "/../view/meters.php",
    '/readings' => require __DIR__ . "/../view/readings.php",
    '/api/readings' => require __DIR__ . "/../view/api/readings.php",
    default => http_response_code(404)
};
