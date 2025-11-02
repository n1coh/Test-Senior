<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\VehicleAlreadyRegisteredException;

final class Fleet
{
    /** @var array<string, Vehicle> */
    private array $vehicles = [];

    public function __construct(
        private readonly string $userId
    ) {
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function registerVehicle(Vehicle $vehicle): void
    {
        $plateNumber = $vehicle->plateNumber();

        if (isset($this->vehicles[$plateNumber])) {
            throw new VehicleAlreadyRegisteredException(
                sprintf('Vehicle %s has already been registered into the fleet', $plateNumber)
            );
        }

        $this->vehicles[$plateNumber] = $vehicle;
    }

    public function hasVehicle(string $plateNumber): bool
    {
        return isset($this->vehicles[$plateNumber]);
    }

    public function getVehicle(string $plateNumber): ?Vehicle
    {
        return $this->vehicles[$plateNumber] ?? null;
    }

    /** @return Vehicle[] */
    public function vehicles(): array
    {
        return array_values($this->vehicles);
    }
}