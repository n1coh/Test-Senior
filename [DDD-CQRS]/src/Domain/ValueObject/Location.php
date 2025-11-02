<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

use App\Domain\Exception\InvalidLocationException;

/**
 * Value Object representing a geographical location.
 * This object is immutable and self-validating.
 */
final class Location implements ValueObjectInterface
{
    private const float MIN_LATITUDE = -90.0;
    private const float MAX_LATITUDE = 90.0;
    private const float MIN_LONGITUDE = -180.0;
    private const float MAX_LONGITUDE = 180.0;
    private const float EARTH_RADIUS_KM = 6371.0;

    /**
     * @param float $latitude Latitude in degrees (-90 to 90)
     * @param float $longitude Longitude in degrees (-180 to 180)
     * @param float|null $altitude Altitude in meters (optional)
     * @throws InvalidLocationException
     */
    public function __construct(
        private readonly float $latitude,
        private readonly float $longitude,
        private readonly ?float $altitude = null
    ) {
        $this->validate();
    }

    /**
     * Creates a Location from an associative array.
     *
     * @param array{latitude: float, longitude: float, altitude?: float|null} $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new self(
            $data['latitude'],
            $data['longitude'],
            $data['altitude'] ?? null
        );
    }

    public function latitude(): float
    {
        return $this->latitude;
    }

    public function longitude(): float
    {
        return $this->longitude;
    }

    public function altitude(): ?float
    {
        return $this->altitude;
    }

    /**
     * Checks if this location is equal to another location.
     * Returns false if the other object is not a Location.
     */
    public function equals(ValueObjectInterface $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }

        return $this->latitude === $other->latitude
            && $this->longitude === $other->longitude
            && $this->altitude === $other->altitude;
    }

    /**
     * Converts the location to an associative array.
     *
     * @return array{latitude: float, longitude: float, altitude: float|null}
     */
    public function toArray(): array
    {
        return [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'altitude' => $this->altitude,
        ];
    }

    /**
     * Returns a string representation of the location.
     */
    public function toString(): string
    {
        $altitudeStr = $this->altitude !== null
            ? sprintf(', altitude: %.2fm', $this->altitude)
            : '';

        return sprintf(
            'Location(lat: %.6f, lon: %.6f%s)',
            $this->latitude,
            $this->longitude,
            $altitudeStr
        );
    }

    /**
     * Calculates the distance to another location using the Haversine formula.
     * Returns the distance in kilometers.
     *
     * @param Location $other
     * @return float Distance in kilometers
     */
    public function distanceTo(Location $other): float
    {
        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($other->latitude);
        $lonTo = deg2rad($other->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) ** 2 +
            cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_KM * $c;
    }

    /**
     * Validates the location coordinates.
     *
     * @throws InvalidLocationException
     */
    private function validate(): void
    {
        if ($this->latitude < self::MIN_LATITUDE || $this->latitude > self::MAX_LATITUDE) {
            throw InvalidLocationException::invalidLatitude($this->latitude);
        }

        if ($this->longitude < self::MIN_LONGITUDE || $this->longitude > self::MAX_LONGITUDE) {
            throw InvalidLocationException::invalidLongitude($this->longitude);
        }
    }
}