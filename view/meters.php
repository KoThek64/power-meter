<?php

declare(strict_types=1);

require __DIR__ . "/../vendor/autoload.php";

use Mattys\PowerMeter\Database;

$conn = Database::getConnection();

$stmt = $conn->prepare("SELECT * FROM meters");
$exec = $stmt->execute();
$fetch = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meters</title>
</head>

<body>
    <table>
        <caption>
            Meters
        </caption>
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">serial number</th>
                <th scope="col">location</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fetch as $meter): ?>
                <tr>
                    <td><?= $meter['id'] ?></td>
                    <td><?= $meter['serial_number'] ?></td>
                    <td><?= $meter['location'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>