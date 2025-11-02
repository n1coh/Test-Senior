<?php

declare(strict_types=1);

namespace App\Application\Command;

final class ParkVehicleCommand
{
    public function __construct(
        public readonly string $userId,
        public readonly string $plateNumber,
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?float $altitude = null
    ) {
    }
}