<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Exception;

use App\Domain\Exception\VehicleAlreadyParkedAtLocationException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(VehicleAlreadyParkedAtLocationException::class)]
final class VehicleAlreadyParkedAtLocationExceptionTest extends TestCase
{
    #[Test]
    public function it_extends_domain_exception(): void
    {
        $exception = new VehicleAlreadyParkedAtLocationException('test message');

        $this->assertInstanceOf(\DomainException::class, $exception);
    }

    #[Test]
    public function it_can_be_created_with_message(): void
    {
        $message = 'Vehicle ABC-123 is already parked at this location';
        $exception = new VehicleAlreadyParkedAtLocationException($message);

        $this->assertSame($message, $exception->getMessage());
    }

    #[Test]
    public function it_can_be_thrown_and_caught(): void
    {
        $this->expectException(VehicleAlreadyParkedAtLocationException::class);
        $this->expectExceptionMessage('already parked');

        throw new VehicleAlreadyParkedAtLocationException('Vehicle is already parked at this location');
    }
}