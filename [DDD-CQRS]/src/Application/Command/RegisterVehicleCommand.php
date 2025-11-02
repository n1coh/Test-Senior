<?php

declare(strict_types=1);

namespace App\Application\Command;

final class RegisterVehicleCommand
{
    public function __construct(
        public readonly string $userId,
        public readonly string $plateNumber
    ) {
    }
}