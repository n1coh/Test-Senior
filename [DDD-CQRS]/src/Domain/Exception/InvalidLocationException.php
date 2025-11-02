<?php

declare(strict_types=1);

namespace App\Domain\Exception;

final class InvalidLocationException extends \DomainException
{
    public static function invalidLatitude(float $latitude): self
    {
        return new self(
            sprintf('Latitude must be between -90 and 90 degrees, got %f', $latitude)
        );
    }

    public static function invalidLongitude(float $longitude): self
    {
        return new self(
            sprintf('Longitude must be between -180 and 180 degrees, got %f', $longitude)
        );
    }
}
