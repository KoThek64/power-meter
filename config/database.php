<?php

$envPath = __DIR__ . "/../.env";

$fichier = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$totalLignes = count($fichier);

$result = [];

for ($i = 0; $i < $totalLignes; $i++){
    $k = explode('=', $fichier[$i], 2);
    $result[$k[0]] = $k[1];
}

return $result;
