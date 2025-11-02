<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Vehicle;
use App\Domain\Exception\VehicleAlreadyParkedAtLocationException;
use App\Domain\ValueObject\Location;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Vehicle::class)]
final class VehicleTest extends TestCase
{
    #[Test]
    public function it_creates_a_vehicle_with_plate_number(): void
    {
        $plateNumber = 'ABC-123';
        $vehicle = new Vehicle($plateNumber);

        $this->assertSame($plateNumber, $vehicle->plateNumber());
    }

    #[Test]
    public function it_starts_without_location(): void
    {
        $vehicle = new Vehicle('ABC-123');

        $this->assertNull($vehicle->location());
    }

    #[Test]
    public function it_parks_at_a_location(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location = new Location(48.8566, 2.3522);

        $vehicle->parkAt($location);

        $this->assertNotNull($vehicle->location());
        $this->assertTrue($location->equals($vehicle->location()));
    }

    #[Test]
    public function it_parks_at_a_location_with_altitude(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location = new Location(48.8566, 2.3522, 35.0);

        $vehicle->parkAt($location);

        $retrievedLocation = $vehicle->location();
        $this->assertNotNull($retrievedLocation);
        $this->assertSame(48.8566, $retrievedLocation->latitude());
        $this->assertSame(2.3522, $retrievedLocation->longitude());
        $this->assertSame(35.0, $retrievedLocation->altitude());
    }

    #[Test]
    public function it_throws_exception_when_parking_at_same_location_twice(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location = new Location(48.8566, 2.3522);

        $vehicle->parkAt($location);

        $this->expectException(VehicleAlreadyParkedAtLocationException::class);
        $this->expectExceptionMessage('ABC-123');
        $this->expectExceptionMessage('already parked at this location');

        $vehicle->parkAt($location);
    }

    #[Test]
    public function it_can_move_to_a_different_location(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $paris = new Location(48.8566, 2.3522);
        $london = new Location(51.5074, -0.1278);

        $vehicle->parkAt($paris);
        $vehicle->parkAt($london);

        $this->assertNotNull($vehicle->location());
        $this->assertTrue($london->equals($vehicle->location()));
        $this->assertFalse($paris->equals($vehicle->location()));
    }

    #[Test]
    public function it_updates_location_when_moving(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location1 = new Location(48.8566, 2.3522);
        $location2 = new Location(51.5074, -0.1278);
        $location3 = new Location(40.7128, -74.0060);

        $vehicle->parkAt($location1);
        $this->assertTrue($location1->equals($vehicle->location()));

        $vehicle->parkAt($location2);
        $this->assertTrue($location2->equals($vehicle->location()));

        $vehicle->parkAt($location3);
        $this->assertTrue($location3->equals($vehicle->location()));
    }

    #[Test]
    public function it_allows_parking_at_same_coordinates_with_different_altitude(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location1 = new Location(48.8566, 2.3522, 35.0);
        $location2 = new Location(48.8566, 2.3522, 40.0);

        $vehicle->parkAt($location1);
        $vehicle->parkAt($location2);

        $this->assertNotNull($vehicle->location());
        $this->assertSame(40.0, $vehicle->location()->altitude());
    }

    #[Test]
    public function it_differentiates_between_location_with_and_without_altitude(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $locationWithoutAltitude = new Location(48.8566, 2.3522);
        $locationWithAltitude = new Location(48.8566, 2.3522, 35.0);

        $vehicle->parkAt($locationWithoutAltitude);
        // Should not throw exception as altitude makes them different
        $vehicle->parkAt($locationWithAltitude);

        $this->assertSame(35.0, $vehicle->location()->altitude());
    }

    #[Test]
    public function it_handles_multiple_vehicles_with_different_plates(): void
    {
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('DEF-456');

        $this->assertNotSame($vehicle1->plateNumber(), $vehicle2->plateNumber());
    }

    #[Test]
    public function it_maintains_plate_number_after_parking(): void
    {
        $plateNumber = 'ABC-123';
        $vehicle = new Vehicle($plateNumber);
        $location = new Location(48.8566, 2.3522);

        $vehicle->parkAt($location);

        $this->assertSame($plateNumber, $vehicle->plateNumber());
    }

    #[Test]
    public function multiple_vehicles_can_park_at_same_location(): void
    {
        $vehicle1 = new Vehicle('ABC-123');
        $vehicle2 = new Vehicle('DEF-456');
        $location = new Location(48.8566, 2.3522);

        $vehicle1->parkAt($location);
        $vehicle2->parkAt($location);

        $this->assertTrue($location->equals($vehicle1->location()));
        $this->assertTrue($location->equals($vehicle2->location()));
    }

    #[Test]
    public function it_handles_parking_after_creation(): void
    {
        $vehicle = new Vehicle('ABC-123');

        $this->assertNull($vehicle->location());

        $location = new Location(48.8566, 2.3522);
        $vehicle->parkAt($location);

        $this->assertNotNull($vehicle->location());
    }

    #[Test]
    public function it_preserves_location_object_reference(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $location = new Location(48.8566, 2.3522);

        $vehicle->parkAt($location);

        $retrievedLocation = $vehicle->location();
        $this->assertSame($location, $retrievedLocation);
    }

    #[Test]
    public function it_handles_special_characters_in_plate_number(): void
    {
        $plateNumber = 'ABC-123-XYZ';
        $vehicle = new Vehicle($plateNumber);

        $this->assertSame($plateNumber, $vehicle->plateNumber());
    }

    #[Test]
    public function it_can_park_at_edge_case_locations(): void
    {
        $vehicle = new Vehicle('ABC-123');
        $northPole = new Location(90.0, 0.0);

        $vehicle->parkAt($northPole);

        $this->assertTrue($northPole->equals($vehicle->location()));
    }
}