<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Exception;

use App\Domain\Exception\VehicleAlreadyRegisteredException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(VehicleAlreadyRegisteredException::class)]
final class VehicleAlreadyRegisteredExceptionTest extends TestCase
{
    #[Test]
    public function it_extends_domain_exception(): void
    {
        $exception = new VehicleAlreadyRegisteredException('test message');

        $this->assertInstanceOf(\DomainException::class, $exception);
    }

    #[Test]
    public function it_can_be_created_with_message(): void
    {
        $message = 'Vehicle ABC-123 has already been registered into the fleet';
        $exception = new VehicleAlreadyRegisteredException($message);

        $this->assertSame($message, $exception->getMessage());
    }

    #[Test]
    public function it_can_be_thrown_and_caught(): void
    {
        $this->expectException(VehicleAlreadyRegisteredException::class);
        $this->expectExceptionMessage('already been registered');

        throw new VehicleAlreadyRegisteredException('Vehicle has already been registered into the fleet');
    }
}