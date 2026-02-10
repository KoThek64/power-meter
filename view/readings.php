<?php

declare(strict_types=1);

require __DIR__ . "/../vendor/autoload.php";

use Mattys\PowerMeter\Database;

$conn = Database::getConnection();

$stmt = $conn->prepare("SELECT * FROM readings");
$exec = $stmt->execute();
$fetch = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Readings</title>
</head>

<body>
    <table>
        <caption>
            readings
        </caption>
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">meter id</th>
                <th scope="col">value</th>
                <th scope="col">read_at</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fetch as $reading): ?>
                <tr>
                    <td><?= $reading['id'] ?></td>
                    <td><?= $reading['meter_id'] ?></td>
                    <td><?= $reading['value'] ?></td>
                    <td><?= $reading['read_at'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>