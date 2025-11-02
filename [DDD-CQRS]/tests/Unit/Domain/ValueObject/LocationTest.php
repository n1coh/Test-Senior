<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidLocationException;
use App\Domain\ValueObject\Location;
use App\Domain\ValueObject\ValueObjectInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Location::class)]
final class LocationTest extends TestCase
{
    #[Test]
    public function it_implements_value_object_interface(): void
    {
        $location = new Location(48.8566, 2.3522);

        $this->assertInstanceOf(ValueObjectInterface::class, $location);
    }

    #[Test]
    public function it_creates_a_valid_location_without_altitude(): void
    {
        $latitude = 48.8566;
        $longitude = 2.3522;

        $location = new Location($latitude, $longitude);

        $this->assertSame($latitude, $location->latitude());
        $this->assertSame($longitude, $location->longitude());
        $this->assertNull($location->altitude());
    }

    #[Test]
    public function it_creates_a_valid_location_with_altitude(): void
    {
        $latitude = 48.8566;
        $longitude = 2.3522;
        $altitude = 35.0;

        $location = new Location($latitude, $longitude, $altitude);

        $this->assertSame($latitude, $location->latitude());
        $this->assertSame($longitude, $location->longitude());
        $this->assertSame($altitude, $location->altitude());
    }

    #[Test]
    #[DataProvider('invalidLatitudeProvider')]
    public function it_throws_exception_for_invalid_latitude(float $invalidLatitude): void
    {
        $this->expectException(InvalidLocationException::class);
        $this->expectExceptionMessage('Latitude');

        new Location($invalidLatitude, 2.3522);
    }

    public static function invalidLatitudeProvider(): array
    {
        return [
            'latitude too high' => [90.1],
            'latitude way too high' => [95.0],
            'latitude too low' => [-90.1],
            'latitude way too low' => [-95.0],
            'latitude extreme high' => [180.0],
            'latitude extreme low' => [-180.0],
        ];
    }

    #[Test]
    #[DataProvider('invalidLongitudeProvider')]
    public function it_throws_exception_for_invalid_longitude(float $invalidLongitude): void
    {
        $this->expectException(InvalidLocationException::class);
        $this->expectExceptionMessage('Longitude');

        new Location(48.8566, $invalidLongitude);
    }

    public static function invalidLongitudeProvider(): array
    {
        return [
            'longitude too high' => [180.1],
            'longitude way too high' => [185.0],
            'longitude too low' => [-180.1],
            'longitude way too low' => [-185.0],
            'longitude extreme high' => [360.0],
            'longitude extreme low' => [-360.0],
        ];
    }

    #[Test]
    #[DataProvider('validCoordinatesProvider')]
    public function it_accepts_valid_coordinates(float $latitude, float $longitude): void
    {
        $location = new Location($latitude, $longitude);

        $this->assertSame($latitude, $location->latitude());
        $this->assertSame($longitude, $location->longitude());
    }

    public static function validCoordinatesProvider(): array
    {
        return [
            'Paris' => [48.8566, 2.3522],
            'North Pole' => [90.0, 0.0],
            'South Pole' => [-90.0, 0.0],
            'International Date Line East' => [0.0, 180.0],
            'International Date Line West' => [0.0, -180.0],
            'Equator Prime Meridian' => [0.0, 0.0],
            'New York' => [40.7128, -74.0060],
            'Tokyo' => [35.6762, 139.6503],
            'Sydney' => [-33.8688, 151.2093],
        ];
    }

    #[Test]
    public function it_compares_two_identical_locations_as_equal(): void
    {
        $location1 = new Location(48.8566, 2.3522, 35.0);
        $location2 = new Location(48.8566, 2.3522, 35.0);

        $this->assertTrue($location1->equals($location2));
        $this->assertTrue($location2->equals($location1));
    }

    #[Test]
    public function it_compares_two_different_locations_as_not_equal(): void
    {
        $paris = new Location(48.8566, 2.3522);
        $london = new Location(51.5074, -0.1278);

        $this->assertFalse($paris->equals($london));
        $this->assertFalse($london->equals($paris));
    }

    #[Test]
    public function it_compares_locations_with_different_altitude_as_not_equal(): void
    {
        $location1 = new Location(48.8566, 2.3522, 35.0);
        $location2 = new Location(48.8566, 2.3522, 40.0);

        $this->assertFalse($location1->equals($location2));
    }

    #[Test]
    public function it_compares_location_with_and_without_altitude_as_not_equal(): void
    {
        $location1 = new Location(48.8566, 2.3522);
        $location2 = new Location(48.8566, 2.3522, 35.0);

        $this->assertFalse($location1->equals($location2));
    }

    #[Test]
    public function it_converts_location_to_array(): void
    {
        $location = new Location(48.8566, 2.3522, 35.0);

        $array = $location->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('latitude', $array);
        $this->assertArrayHasKey('longitude', $array);
        $this->assertArrayHasKey('altitude', $array);
        $this->assertSame(48.8566, $array['latitude']);
        $this->assertSame(2.3522, $array['longitude']);
        $this->assertSame(35.0, $array['altitude']);
    }

    #[Test]
    public function it_converts_location_without_altitude_to_array(): void
    {
        $location = new Location(48.8566, 2.3522);

        $array = $location->toArray();

        $this->assertIsArray($array);
        $this->assertNull($array['altitude']);
    }

    #[Test]
    public function it_creates_location_from_array_with_altitude(): void
    {
        $data = [
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'altitude' => 10.0,
        ];

        $location = Location::fromArray($data);

        $this->assertSame(40.7128, $location->latitude());
        $this->assertSame(-74.0060, $location->longitude());
        $this->assertSame(10.0, $location->altitude());
    }

    #[Test]
    public function it_creates_location_from_array_without_altitude(): void
    {
        $data = [
            'latitude' => 40.7128,
            'longitude' => -74.0060,
        ];

        $location = Location::fromArray($data);

        $this->assertSame(40.7128, $location->latitude());
        $this->assertSame(-74.0060, $location->longitude());
        $this->assertNull($location->altitude());
    }

    #[Test]
    public function it_validates_coordinates_when_creating_from_array(): void
    {
        $data = [
            'latitude' => 95.0,
            'longitude' => 2.3522,
        ];

        $this->expectException(InvalidLocationException::class);

        Location::fromArray($data);
    }

    #[Test]
    public function it_returns_string_representation_without_altitude(): void
    {
        $location = new Location(48.8566, 2.3522);

        $string = $location->toString();

        $this->assertStringContainsString('48.8566', $string);
        $this->assertStringContainsString('2.3522', $string);
        $this->assertStringContainsString('Location', $string);
    }

    #[Test]
    public function it_returns_string_representation_with_altitude(): void
    {
        $location = new Location(48.8566, 2.3522, 35.0);

        $string = $location->toString();

        $this->assertStringContainsString('48.8566', $string);
        $this->assertStringContainsString('2.3522', $string);
        $this->assertStringContainsString('35.00', $string);
        $this->assertStringContainsString('altitude', $string);
    }

    #[Test]
    #[DataProvider('distanceCalculationProvider')]
    public function it_calculates_distance_between_two_locations(
        Location $from,
        Location $to,
        float $expectedDistance,
        float $tolerance
    ): void {
        $distance = $from->distanceTo($to);

        $this->assertEqualsWithDelta($expectedDistance, $distance, $tolerance);
    }

    public static function distanceCalculationProvider(): array
    {
        return [
            'Paris to London' => [
                new Location(48.8566, 2.3522),
                new Location(51.5074, -0.1278),
                344.0, // km
                1.0, // tolerance
            ],
            'New York to Los Angeles' => [
                new Location(40.7128, -74.0060),
                new Location(34.0522, -118.2437),
                3944.0, // km
                10.0, // tolerance
            ],
            'Same location (Paris)' => [
                new Location(48.8566, 2.3522),
                new Location(48.8566, 2.3522),
                0.0, // km
                0.1, // tolerance
            ],
            'Sydney to Tokyo' => [
                new Location(-33.8688, 151.2093),
                new Location(35.6762, 139.6503),
                7820.0, // km
                10.0, // tolerance
            ],
        ];
    }

    #[Test]
    public function it_calculates_distance_symmetrically(): void
    {
        $paris = new Location(48.8566, 2.3522);
        $london = new Location(51.5074, -0.1278);

        $distanceParisToLondon = $paris->distanceTo($london);
        $distanceLondonToParis = $london->distanceTo($paris);

        $this->assertEqualsWithDelta($distanceParisToLondon, $distanceLondonToParis, 0.001);
    }

    #[Test]
    public function it_is_immutable(): void
    {
        $latitude = 48.8566;
        $longitude = 2.3522;
        $altitude = 35.0;

        $location = new Location($latitude, $longitude, $altitude);

        // Properties are readonly, so this test verifies they haven't changed
        $this->assertSame($latitude, $location->latitude());
        $this->assertSame($longitude, $location->longitude());
        $this->assertSame($altitude, $location->altitude());

        // Creating a new location should not affect the original
        $otherLocation = new Location(51.5074, -0.1278);

        $this->assertSame($latitude, $location->latitude());
        $this->assertSame($longitude, $location->longitude());
        $this->assertSame($altitude, $location->altitude());
    }

    #[Test]
    public function it_can_be_serialized_and_deserialized(): void
    {
        $original = new Location(48.8566, 2.3522, 35.0);

        $array = $original->toArray();
        $deserialized = Location::fromArray($array);

        $this->assertTrue($original->equals($deserialized));
        $this->assertSame($original->latitude(), $deserialized->latitude());
        $this->assertSame($original->longitude(), $deserialized->longitude());
        $this->assertSame($original->altitude(), $deserialized->altitude());
    }

    #[Test]
    public function it_handles_edge_case_coordinates(): void
    {
        // Test boundary values
        $northPole = new Location(90.0, 0.0);
        $southPole = new Location(-90.0, 0.0);
        $dateLineEast = new Location(0.0, 180.0);
        $dateLineWest = new Location(0.0, -180.0);

        $this->assertSame(90.0, $northPole->latitude());
        $this->assertSame(-90.0, $southPole->latitude());
        $this->assertSame(180.0, $dateLineEast->longitude());
        $this->assertSame(-180.0, $dateLineWest->longitude());
    }

    #[Test]
    public function it_calculates_correct_distance_for_antipodal_points(): void
    {
        // North Pole and South Pole are truly antipodal points
        $northPole = new Location(90.0, 0.0);
        $southPole = new Location(-90.0, 0.0);

        $distance = $northPole->distanceTo($southPole);

        // Distance should be approximately half the Earth's circumference (π * radius)
        // Half circumference = π * 6371 km ≈ 20015 km
        $expectedDistance = 20015.0; // km (approximately)
        $this->assertEqualsWithDelta($expectedDistance, $distance, 10.0);
    }

    #[Test]
    public function it_returns_false_when_comparing_with_different_value_object_type(): void
    {
        $location = new Location(48.8566, 2.3522);
        $differentVO = new class implements ValueObjectInterface {
            public function equals(ValueObjectInterface $other): bool
            {
                return false;
            }

            public function toArray(): array
            {
                return [];
            }

            public function toString(): string
            {
                return '';
            }

            public static function fromArray(array $data): static
            {
                return new self();
            }
        };

        $this->assertFalse($location->equals($differentVO));
    }
}
