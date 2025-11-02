<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Command;

use App\Application\Command\RegisterVehicleCommand;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(RegisterVehicleCommand::class)]
final class RegisterVehicleCommandTest extends TestCase
{
    #[Test]
    public function it_creates_command_with_user_id_and_plate_number(): void
    {
        $userId = 'user-123';
        $plateNumber = 'ABC-123';

        $command = new RegisterVehicleCommand($userId, $plateNumber);

        $this->assertSame($userId, $command->userId);
        $this->assertSame($plateNumber, $command->plateNumber);
    }

    #[Test]
    public function it_has_readonly_properties(): void
    {
        $command = new RegisterVehicleCommand('user-123', 'ABC-123');

        $this->assertSame('user-123', $command->userId);
        $this->assertSame('ABC-123', $command->plateNumber);
    }

    #[Test]
    public function it_accepts_different_user_ids(): void
    {
        $command1 = new RegisterVehicleCommand('user-123', 'ABC-123');
        $command2 = new RegisterVehicleCommand('user-456', 'ABC-123');

        $this->assertNotSame($command1->userId, $command2->userId);
    }

    #[Test]
    public function it_accepts_different_plate_numbers(): void
    {
        $command1 = new RegisterVehicleCommand('user-123', 'ABC-123');
        $command2 = new RegisterVehicleCommand('user-123', 'DEF-456');

        $this->assertNotSame($command1->plateNumber, $command2->plateNumber);
    }

    #[Test]
    public function it_handles_special_characters_in_plate_number(): void
    {
        $plateNumber = 'ABC-123-XYZ';
        $command = new RegisterVehicleCommand('user-123', $plateNumber);

        $this->assertSame($plateNumber, $command->plateNumber);
    }
}