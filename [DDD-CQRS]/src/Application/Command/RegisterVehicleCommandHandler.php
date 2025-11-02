<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\Fleet;
use App\Domain\Entity\Vehicle;
use App\Domain\Repository\FleetRepositoryInterface;

final class RegisterVehicleCommandHandler
{
    public function __construct(
        private readonly FleetRepositoryInterface $fleetRepository
    ) {
    }

    public function handle(RegisterVehicleCommand $command): void
    {
        $fleet = $this->fleetRepository->findByUserId($command->userId);

        if ($fleet === null) {
            $fleet = new Fleet($command->userId);
        }

        $vehicle = new Vehicle($command->plateNumber);
        $fleet->registerVehicle($vehicle);

        $this->fleetRepository->save($fleet);
    }
}