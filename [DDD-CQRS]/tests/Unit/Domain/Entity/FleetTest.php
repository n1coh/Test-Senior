<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Fleet;
use App\Domain\Entity\Vehicle;
use App\Domain\Exception\VehicleAlreadyRegisteredException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Fleet::class)]
final class FleetTest extends TestCase
{
    #[Test]
    public function it_creates_a_fleet_with_user_id(): void
    {
        $userId = 'user-123';
        $fleet = new Fleet($userId);

        $this->assertSame($userId, $fleet->userId());
    }

    #[Test]
    public function it_starts_with_no_vehicles(): void
    {
        $fleet = new Fleet('user-123');

        $this->assertCount(0, $fleet->vehicles());
        $this->assertIsArray($fleet->vehicles());
    }

    #[Test]
    public function it_registers_a_vehicle(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle);

        $this->assertTrue($fleet->hasVehicle('ABC-123'));
        $this->assertCount(1, $fleet->vehicles());
    }

    #[Test]
    public function it_registers_multiple_vehicles(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('DEF-456');
        $vehicle3 = new Vehicle('GHI-789');

        $fleet->registerVehicle($vehicle1);
        $fleet->registerVehicle($vehicle2);
        $fleet->registerVehicle($vehicle3);

        $this->assertCount(3, $fleet->vehicles());
        $this->assertTrue($fleet->hasVehicle('ABC-123'));
        $this->assertTrue($fleet->hasVehicle('DEF-456'));
        $this->assertTrue($fleet->hasVehicle('GHI-789'));
    }

    #[Test]
    public function it_throws_exception_when_registering_same_vehicle_twice(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle);

        $this->expectException(VehicleAlreadyRegisteredException::class);
        $this->expectExceptionMessage('ABC-123');
        $this->expectExceptionMessage('already been registered');

        $fleet->registerVehicle($vehicle);
    }

    #[Test]
    public function it_throws_exception_when_registering_vehicle_with_same_plate_number(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle1);

        $this->expectException(VehicleAlreadyRegisteredException::class);

        $fleet->registerVehicle($vehicle2);
    }

    #[Test]
    public function it_returns_false_for_unregistered_vehicle(): void
    {
        $fleet = new Fleet('user-123');

        $this->assertFalse($fleet->hasVehicle('ABC-123'));
    }

    #[Test]
    public function it_gets_a_registered_vehicle(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle);

        $retrievedVehicle = $fleet->getVehicle('ABC-123');

        $this->assertNotNull($retrievedVehicle);
        $this->assertSame($vehicle, $retrievedVehicle);
        $this->assertSame('ABC-123', $retrievedVehicle->plateNumber());
    }

    #[Test]
    public function it_returns_null_for_unregistered_vehicle(): void
    {
        $fleet = new Fleet('user-123');

        $vehicle = $fleet->getVehicle('ABC-123');

        $this->assertNull($vehicle);
    }

    #[Test]
    public function it_returns_all_vehicles(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('DEF-456');

        $fleet->registerVehicle($vehicle1);
        $fleet->registerVehicle($vehicle2);

        $vehicles = $fleet->vehicles();

        $this->assertCount(2, $vehicles);
        $this->assertContains($vehicle1, $vehicles);
        $this->assertContains($vehicle2, $vehicles);
    }

    #[Test]
    public function it_returns_vehicles_as_array_of_values_not_keys(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle);

        $vehicles = $fleet->vehicles();

        // array_values ensures numeric keys starting from 0
        $this->assertArrayHasKey(0, $vehicles);
        $this->assertSame($vehicle, $vehicles[0]);
    }

    #[Test]
    public function it_maintains_vehicle_state_after_registration(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123');

        $fleet->registerVehicle($vehicle);

        $retrievedVehicle = $fleet->getVehicle('ABC-123');

        // Vehicle should maintain its state
        $this->assertSame($vehicle->plateNumber(), $retrievedVehicle->plateNumber());
        $this->assertSame($vehicle->location(), $retrievedVehicle->location());
    }

    #[Test]
    public function it_handles_special_characters_in_plate_numbers(): void
    {
        $fleet = new Fleet('user-123');
        $vehicle = new Vehicle('ABC-123-XYZ');

        $fleet->registerVehicle($vehicle);

        $this->assertTrue($fleet->hasVehicle('ABC-123-XYZ'));
    }

    #[Test]
    public function different_fleets_can_have_same_vehicle_plate(): void
    {
        $fleet1 = new Fleet('user-123');
        $fleet2 = new Fleet('user-456');
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('ABC-123');

        $fleet1->registerVehicle($vehicle1);
        $fleet2->registerVehicle($vehicle2);

        $this->assertTrue($fleet1->hasVehicle('ABC-123'));
        $this->assertTrue($fleet2->hasVehicle('ABC-123'));
    }

    #[Test]
    public function it_identifies_fleet_by_user_id(): void
    {
        $userId1 = 'user-123';
        $userId2 = 'user-456';

        $fleet1 = new Fleet($userId1);
        $fleet2 = new Fleet($userId2);

        $this->assertSame($userId1, $fleet1->userId());
        $this->assertSame($userId2, $fleet2->userId());
        $this->assertNotSame($fleet1->userId(), $fleet2->userId());
    }
}