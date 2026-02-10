<?php

declare(strict_types=1);

namespace Mattys\PowerMeter\Models;

class Meter
{
    public function __construct(
        private readonly int $id,
        private readonly string $serialNumber,
        private readonly string $location
    ) {}

    public function getId() : int{
        return $this->id;
    }

    public function getSerialNumber() : string {
        return $this->serialNumber;
    }

    public function getLocation() : string {
        return $this->location;
    }
}
