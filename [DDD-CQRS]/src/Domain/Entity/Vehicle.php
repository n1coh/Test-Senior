<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\VehicleAlreadyParkedAtLocationException;
use App\Domain\ValueObject\Location;

final class Vehicle
{
    private ?Location $location = null;

    public function __construct(
        private readonly string $plateNumber
    ) {
    }

    public function plateNumber(): string
    {
        return $this->plateNumber;
    }

    public function location(): ?Location
    {
        return $this->location;
    }

    public function parkAt(Location $location): void
    {
        if ($this->location !== null && $this->location->equals($location)) {
            throw new VehicleAlreadyParkedAtLocationException(
                sprintf('Vehicle %s is already parked at this location', $this->plateNumber)
            );
        }

        $this->location = $location;
    }
}