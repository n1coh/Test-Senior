<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Command;

use App\Application\Command\RegisterVehicleCommand;
use App\Application\Command\RegisterVehicleCommandHandler;
use App\Domain\Entity\Fleet;
use App\Domain\Exception\VehicleAlreadyRegisteredException;
use App\Domain\Repository\FleetRepositoryInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegisterVehicleCommandHandler::class)]
final class RegisterVehicleCommandHandlerTest extends TestCase
{
    private FleetRepositoryInterface $repository;
    private RegisterVehicleCommandHandler $handler;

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

            public function getSavedFleet(): ?Fleet
            {
                return !empty($this->fleets) ? array_values($this->fleets)[0] : null;
            }
        };

        $this->handler = new RegisterVehicleCommandHandler($this->repository);
    }

    #[Test]
    public function it_creates_new_fleet_when_none_exists(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->handler->handle($command);

        $savedFleet = $this->repository->findByUserId('user-123');
        $this->assertNotNull($savedFleet);
        $this->assertSame('user-123', $savedFleet->userId());
    }

    #[Test]
    public function it_registers_vehicle_into_new_fleet(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->handler->handle($command);

        $fleet = $this->repository->findByUserId('user-123');
        $this->assertTrue($fleet->hasVehicle('ABC-123'));
    }

    #[Test]
    public function it_registers_vehicle_into_existing_fleet(): void
    {
        $fleet = new Fleet('user-123');
        $this->repository->save($fleet);

        $command = new RegisterVehicleCommand('user-123', 'ABC-123');
        $this->handler->handle($command);

        $updatedFleet = $this->repository->findByUserId('user-123');
        $this->assertTrue($updatedFleet->hasVehicle('ABC-123'));
    }

    #[Test]
    public function it_registers_multiple_vehicles_into_fleet(): void
    {
        $command1 = new RegisterVehicleCommand('user-123', 'ABC-123');
        $command2 = new RegisterVehicleCommand('user-123', 'DEF-456');

        $this->handler->handle($command1);
        $this->handler->handle($command2);

        $fleet = $this->repository->findByUserId('user-123');
        $this->assertTrue($fleet->hasVehicle('ABC-123'));
        $this->assertTrue($fleet->hasVehicle('DEF-456'));
        $this->assertCount(2, $fleet->vehicles());
    }

    #[Test]
    public function it_throws_exception_when_registering_duplicate_vehicle(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->handler->handle($command);

        $this->expectException(VehicleAlreadyRegisteredException::class);

        $this->handler->handle($command);
    }

    #[Test]
    public function it_saves_fleet_after_registration(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->handler->handle($command);

        $fleet = $this->repository->findByUserId('user-123');
        $this->assertNotNull($fleet);
    }

    #[Test]
    public function it_handles_different_users(): void
    {
        $command1 = new RegisterVehicleCommand('user-123', 'ABC-123');
        $command2 = new RegisterVehicleCommand('user-456', 'DEF-456');

        $this->handler->handle($command1);
        $this->handler->handle($command2);

        $fleet1 = $this->repository->findByUserId('user-123');
        $fleet2 = $this->repository->findByUserId('user-456');

        $this->assertTrue($fleet1->hasVehicle('ABC-123'));
        $this->assertFalse($fleet1->hasVehicle('DEF-456'));
    }

    #[Test]
    public function it_creates_vehicle_from_command_data(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->handler->handle($command);

        $fleet = $this->repository->findByUserId('user-123');
        $vehicle = $fleet->getVehicle('ABC-123');

        $this->assertNotNull($vehicle);
        $this->assertSame('ABC-123', $vehicle->plateNumber());
    }
}