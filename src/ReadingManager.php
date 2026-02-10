<?php

declare(strict_types=1);

namespace Mattys\PowerMeter;

use PDO;

class ReadingManager
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function importFromJson(string $filePath): void
    {
        $content = file_get_contents($filePath);
        $tab = json_decode($content, true);

        $stmt = $this->pdo->prepare('INSERT INTO readings (meter_id, value, read_at) VALUES (:meter_id, :value, :read_at)');
        foreach ($tab as $element) {
            $stmt->execute($element);
        }
    }
}
