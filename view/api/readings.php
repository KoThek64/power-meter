<?php

declare(strict_types=1);

require __DIR__ . "/../../vendor/autoload.php";

use Mattys\PowerMeter\Database;

$connexion = Database::getConnection();
if (!isset($_GET['meter'])){
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(["error" => "le paramètre meter est requis"], JSON_UNESCAPED_UNICODE);
    exit;
}
if (!is_numeric($_GET['meter'])){
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(["error" => "le paramètre donné n'est pas bon"], JSON_UNESCAPED_UNICODE);
    exit;
}
$meter = $_GET['meter'];

$stmt = $connexion->prepare('SELECT * FROM readings where meter_id = :meter_id');
$exec = $stmt->execute(['meter_id' => $meter]);
$fetch = $stmt->fetchAll();
if (empty($fetch)){
    http_response_code(404);
    header('Content-type: application/json');
    echo json_encode(["error" => "Aucun relevé trouvé pour ce compteur"], JSON_UNESCAPED_UNICODE);
    exit;
}

header('Content-Type: application/json');

echo json_encode($fetch);