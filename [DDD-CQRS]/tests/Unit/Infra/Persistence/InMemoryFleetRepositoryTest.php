<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infra\Persistence;

use App\Domain\Entity\Fleet;
use App\Domain\Entity\Vehicle;
use App\Domain\Repository\FleetRepositoryInterface;
use App\Infra\Persistence\InMemoryFleetRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(InMemoryFleetRepository::class)]
final class InMemoryFleetRepositoryTest extends TestCase
{
    private InMemoryFleetRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new InMemoryFleetRepository();
    }

    #[Test]
    public function it_implements_fleet_repository_interface(): void
    {
        $this->assertInstanceOf(FleetRepositoryInterface::class, $this->repository);
    }

    #[Test]
    public function it_returns_null_when_fleet_not_found(): void
    {
        $fleet = $this->repository->findByUserId('user-123');

        $this->assertNull($fleet);
    }

    #[Test]
    public function it_saves_and_retrieves_fleet(): void
    {
        $fleet = new Fleet('user-123');

        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-123');

        $this->assertNotNull($retrievedFleet);
        $this->assertSame($fleet, $retrievedFleet);
        $this->assertSame('user-123', $retrievedFleet->userId());
    }

    #[Test]
    public function it_saves_multiple_fleets(): void
    {
        $fleet1 = new Fleet('user-123');
        $fleet2 = new Fleet('user-456');

        $this->repository->save($fleet1);
        $this->repository->save($fleet2);

        $retrievedFleet1 = $this->repository->findByUserId('user-123');
        $retrievedFleet2 = $this->repository->findByUserId('user-456');

        $this->assertNotNull($retrievedFleet1);
        $this->assertNotNull($retrievedFleet2);
        $this->assertSame('user-123', $retrievedFleet1->userId());
        $this->assertSame('user-456', $retrievedFleet2->userId());
    }

    #[Test]
    public function it_overwrites_existing_fleet_on_save(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle1 = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle1);

        $this->repository->save($fleet);

        // Add another vehicle
        $vehicle2 = new Vehicle('DEF-456');
        $fleet->registerVehicle($vehicle2);

        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-123');

        $this->assertCount(2, $retrievedFleet->vehicles());
        $this->assertTrue($retrievedFleet->hasVehicle('ABC-123'));
        $this->assertTrue($retrievedFleet->hasVehicle('DEF-456'));
    }

    #[Test]
    public function it_persists_fleet_state(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);

        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-123');

        $this->assertTrue($retrievedFleet->hasVehicle('ABC-123'));
        $this->assertCount(1, $retrievedFleet->vehicles());
    }

    #[Test]
    public function it_returns_same_fleet_instance(): void
    {
        $fleet = new Fleet('user-123');

        $this->repository->save($fleet);

        $retrievedFleet1 = $this->repository->findByUserId('user-123');
        $retrievedFleet2 = $this->repository->findByUserId('user-123');

        $this->assertSame($retrievedFleet1, $retrievedFleet2);
    }

    #[Test]
    public function it_isolates_different_user_fleets(): void
    {
        $fleet1 = new Fleet('user-123');
        $vehicle1 = new Vehicle('ABC-123');
        $fleet1->registerVehicle($vehicle1);

        $fleet2 = new Fleet('user-456');
        $vehicle2 = new Vehicle('DEF-456');
        $fleet2->registerVehicle($vehicle2);

        $this->repository->save($fleet1);
        $this->repository->save($fleet2);

        $retrievedFleet1 = $this->repository->findByUserId('user-123');
        $retrievedFleet2 = $this->repository->findByUserId('user-456');

        $this->assertTrue($retrievedFleet1->hasVehicle('ABC-123'));
        $this->assertFalse($retrievedFleet1->hasVehicle('DEF-456'));

        $this->assertTrue($retrievedFleet2->hasVehicle('DEF-456'));
        $this->assertFalse($retrievedFleet2->hasVehicle('ABC-123'));
    }

    #[Test]
    public function it_handles_empty_fleet(): void
    {
        $fleet = new Fleet('user-123');

        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-123');

        $this->assertNotNull($retrievedFleet);
        $this->assertCount(0, $retrievedFleet->vehicles());
    }

    #[Test]
    public function it_finds_fleet_by_exact_user_id(): void
    {
        $fleet1 = new Fleet('user-123');
        $fleet2 = new Fleet('user-456');

        $this->repository->save($fleet1);
        $this->repository->save($fleet2);

        $retrievedFleet = $this->repository->findByUserId('user-123');

        $this->assertNotNull($retrievedFleet);
        $this->assertSame('user-123', $retrievedFleet->userId());
        $this->assertNotSame('user-456', $retrievedFleet->userId());
    }

    #[Test]
    public function it_returns_null_for_non_existent_user(): void
    {
        $fleet = new Fleet('user-123');
        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-456');

        $this->assertNull($retrievedFleet);
    }

    #[Test]
    public function it_maintains_vehicle_location_state(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');
        $fleet->registerVehicle($vehicle);

        $this->repository->save($fleet);

        $retrievedFleet = $this->repository->findByUserId('user-123');
        $retrievedVehicle = $retrievedFleet->getVehicle('ABC-123');

        $this->assertNull($retrievedVehicle->location());
    }

    #[Test]
    public function it_acts_as_in_memory_storage(): void
    {
        // This is an in-memory repository, so data should not persist across instances
        $repository1 = new InMemoryFleetRepository();
        $repository2 = new InMemoryFleetRepository();

        $fleet = new Fleet('user-123');
        $repository1->save($fleet);

        $retrievedFromRepo1 = $repository1->findByUserId('user-123');
        $retrievedFromRepo2 = $repository2->findByUserId('user-123');

        $this->assertNotNull($retrievedFromRepo1);
        $this->assertNull($retrievedFromRepo2);
    }
}