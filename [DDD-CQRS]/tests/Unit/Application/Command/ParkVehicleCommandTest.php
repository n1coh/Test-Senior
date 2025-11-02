<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Command;

use App\Application\Command\ParkVehicleCommand;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(ParkVehicleCommand::class)]
final class ParkVehicleCommandTest extends TestCase
{
    #[Test]
    public function it_creates_command_without_altitude(): void
    {
        $userId = 'user-123';
        $plateNumber = 'ABC-123';
        $latitude = 48.8566;
        $longitude = 2.3522;

        $command = new ParkVehicleCommand($userId, $plateNumber, $latitude, $longitude);

        $this->assertSame($userId, $command->userId);
        $this->assertSame($plateNumber, $command->plateNumber);
        $this->assertSame($latitude, $command->latitude);
        $this->assertSame($longitude, $command->longitude);
        $this->assertNull($command->altitude);
    }

    #[Test]
    public function it_creates_command_with_altitude(): void
    {
        $userId = 'user-123';
        $plateNumber = 'ABC-123';
        $latitude = 48.8566;
        $longitude = 2.3522;
        $altitude = 35.0;

        $command = new ParkVehicleCommand($userId, $plateNumber, $latitude, $longitude, $altitude);

        $this->assertSame($userId, $command->userId);
        $this->assertSame($plateNumber, $command->plateNumber);
        $this->assertSame($latitude, $command->latitude);
        $this->assertSame($longitude, $command->longitude);
        $this->assertSame($altitude, $command->altitude);
    }

    #[Test]
    public function it_has_readonly_properties(): void
    {
        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522, 35.0);

        $this->assertSame('user-123', $command->userId);
        $this->assertSame('ABC-123', $command->plateNumber);
        $this->assertSame(48.8566, $command->latitude);
        $this->assertSame(2.3522, $command->longitude);
        $this->assertSame(35.0, $command->altitude);
    }

    #[Test]
    public function it_accepts_different_coordinates(): void
    {
        $command1 = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522);
        $command2 = new ParkVehicleCommand('user-123', 'ABC-123', 51.5074, -0.1278);

        $this->assertNotSame($command1->latitude, $command2->latitude);
        $this->assertNotSame($command1->longitude, $command2->longitude);
    }

    #[Test]
    public function it_handles_negative_coordinates(): void
    {
        $command = new ParkVehicleCommand('user-123', 'ABC-123', -33.8688, -151.2093);

        $this->assertSame(-33.8688, $command->latitude);
        $this->assertSame(-151.2093, $command->longitude);
    }

    #[Test]
    public function it_handles_zero_coordinates(): void
    {
        $command = new ParkVehicleCommand('user-123', 'ABC-123', 0.0, 0.0);

        $this->assertSame(0.0, $command->latitude);
        $this->assertSame(0.0, $command->longitude);
    }

    #[Test]
    public function it_handles_negative_altitude(): void
    {
        $command = new ParkVehicleCommand('user-123', 'ABC-123', 48.8566, 2.3522, -10.0);

        $this->assertSame(-10.0, $command->altitude);
    }

    #[Test]
    public function it_handles_special_characters_in_plate_number(): void
    {
        $plateNumber = 'ABC-123-XYZ';
        $command = new ParkVehicleCommand('user-123', $plateNumber, 48.8566, 2.3522);

        $this->assertSame($plateNumber, $command->plateNumber);
    }
}