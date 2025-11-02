<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Repository\FleetRepositoryInterface;
use App\Domain\ValueObject\Location;

final class ParkVehicleCommandHandler
{
    public function __construct(
        private readonly FleetRepositoryInterface $fleetRepository
    ) {
    }

    public function handle(ParkVehicleCommand $command): void
    {
        $fleet = $this->fleetRepository->findByUserId($command->userId);

        if ($fleet === null) {
            throw new \RuntimeException('Fleet not found');
        }

        $vehicle = $fleet->getVehicle($command->plateNumber);

        if ($vehicle === null) {
            throw new \RuntimeException('Vehicle not found in fleet');
        }

        $location = new Location(
            $command->latitude,
            $command->longitude,
            $command->altitude
        );

        $vehicle->parkAt($location);

        $this->fleetRepository->save($fleet);
    }
}