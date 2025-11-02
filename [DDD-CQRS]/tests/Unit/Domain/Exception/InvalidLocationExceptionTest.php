<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Exception;

use App\Domain\Exception\InvalidLocationException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvalidLocationException::class)]
final class InvalidLocationExceptionTest extends TestCase
{
    #[Test]
    public function it_creates_exception_for_invalid_latitude(): void
    {
        $latitude = 95.0;

        $exception = InvalidLocationException::invalidLatitude($latitude);

        $this->assertInstanceOf(InvalidLocationException::class, $exception);
        $this->assertInstanceOf(\DomainException::class, $exception);
        $this->assertStringContainsString('Latitude', $exception->getMessage());
        $this->assertStringContainsString('95', $exception->getMessage());
        $this->assertStringContainsString('-90', $exception->getMessage());
        $this->assertStringContainsString('90', $exception->getMessage());
    }

    #[Test]
    public function it_creates_exception_for_invalid_longitude(): void
    {
        $longitude = 185.0;

        $exception = InvalidLocationException::invalidLongitude($longitude);

        $this->assertInstanceOf(InvalidLocationException::class, $exception);
        $this->assertInstanceOf(\DomainException::class, $exception);
        $this->assertStringContainsString('Longitude', $exception->getMessage());
        $this->assertStringContainsString('185', $exception->getMessage());
        $this->assertStringContainsString('-180', $exception->getMessage());
        $this->assertStringContainsString('180', $exception->getMessage());
    }

    #[Test]
    public function it_provides_meaningful_message_for_invalid_latitude(): void
    {
        $exception = InvalidLocationException::invalidLatitude(100.0);

        $message = $exception->getMessage();

        $this->assertStringContainsString('between', $message);
        $this->assertStringContainsString('degrees', $message);
    }

    #[Test]
    public function it_provides_meaningful_message_for_invalid_longitude(): void
    {
        $exception = InvalidLocationException::invalidLongitude(200.0);

        $message = $exception->getMessage();

        $this->assertStringContainsString('between', $message);
        $this->assertStringContainsString('degrees', $message);
    }

    #[Test]
    public function it_can_be_thrown_and_caught(): void
    {
        $this->expectException(InvalidLocationException::class);

        throw InvalidLocationException::invalidLatitude(95.0);
    }

    #[Test]
    public function it_extends_domain_exception(): void
    {
        $exception = InvalidLocationException::invalidLatitude(95.0);

        $this->assertInstanceOf(\DomainException::class, $exception);
    }
}