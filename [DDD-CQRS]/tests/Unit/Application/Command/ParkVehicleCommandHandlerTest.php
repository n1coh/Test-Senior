<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Command;

use App\Application\Command\ParkVehicleCommand;
use App\Application\Command\ParkVehicleCommandHandler;
use App\Domain\Entity\Fleet;
use App\Domain\Entity\Vehicle;
use App\Domain\Exception\VehicleAlreadyParkedAtLocationException;
use App\Domain\Repository\FleetRepositoryInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(ParkVehicleCommandHandler::class)]
final class ParkVehicleCommandHandlerTest extends TestCase
{
    private FleetRepositoryInterface $repository;
    private ParkVehicleCommandHandler $handler;

    protected function setUp(): void
    {
        $this->repository = new class implements FleetRepositoryInterface {
            /** @var array<string, Fleet> */
            private array $fleets = [];

            public function findByUserId(string $userId): ?Fleet
            {
                return $this->fleets[$userId] ?? null;
            }

            public function save(Fleet $fleet): void
            {
                $this->fleets[$fleet->userId()] = $fleet;
            }
        };

        $this->handler = new ParkVehicleCommandHandler($this->repository);
    }

    #[Test]
    public function it_parks_vehicle_at_location(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->handler->handle($command);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $updatedVehicle = $updatedFleet->getVehicle('ABC-123');

        $this->assertNotNull($updatedVehicle->location());
        $this->assertSame(48.8566, $updatedVehicle->location()->latitude());
        $this->assertSame(2.3522, $updatedVehicle->location()->longitude());
    }

    #[Test]
    public function it_parks_vehicle_with_altitude(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522, 35.0);

        $this->handler->handle($command);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $updatedVehicle = $updatedFleet->getVehicle('ABC-123');

        $this->assertSame(35.0, $updatedVehicle->location()->altitude());
    }

    #[Test]
    public function it_throws_exception_when_fleet_not_found(): void
    {
        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Fleet not found');

        $this->handler->handle($command);
    }

    #[Test]
    public function it_throws_exception_when_vehicle_not_found(): void
    {
        $fleet = new Fleet('user-123');
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Vehicle not found in fleet');

        $this->handler->handle($command);
    }

    #[Test]
    public function it_throws_exception_when_parking_at_same_location_twice(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->handler->handle($command);

        $this->expectException(VehicleAlreadyParkedAtLocationException::class);

        $this->handler->handle($command);
    }

    #[Test]
    public function it_saves_fleet_after_parking(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->handler->handle($command);

        $savedFleet = $this->repository->findByUserId('user-123');
        $this->assertNotNull($savedFleet);
    }

    #[Test]
    public function it_can_move_vehicle_to_different_location(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command1 = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);
        $command2 = new ParkVehicleCommand('user-123', 'ABC-123', 51.5074, -0.1278);

        $this->handler->handle($command1);
        $this->handler->handle($command2);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $updatedVehicle = $updatedFleet->getVehicle('ABC-123');

        $this->assertSame(51.5074, $updatedVehicle->location()->latitude());
        $this->assertSame(-0.1278, $updatedVehicle->location()->longitude());
    }

    #[Test]
    public function it_creates_location_from_command_data(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 40.7128, -74.0060, 10.0);

        $this->handler->handle($command);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $updatedVehicle = $updatedFleet->getVehicle('ABC-123');
        $location = $updatedVehicle->location();

        $this->assertSame(40.7128, $location->latitude());
        $this->assertSame(-74.0060, $location->longitude());
        $this->assertSame(10.0, $location->altitude());
    }

    #[Test]
    public function it_handles_parking_without_altitude(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);
        $this->repository->save($fleet);

        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);

        $this->handler->handle($command);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $updatedVehicle = $updatedFleet->getVehicle('ABC-123');

        $this->assertNull($updatedVehicle->location()->altitude());
    }
}