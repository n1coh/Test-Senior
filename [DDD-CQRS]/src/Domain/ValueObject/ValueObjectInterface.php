<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

/**
 * Interface that all Value Objects must implement.
 *
 * Value Objects are immutable objects that represent a descriptive aspect of the domain
 * with no conceptual identity. They are defined only by their attributes.
 */
interface ValueObjectInterface
{
    /**
     * Compares this value object with another for equality.
     * Two value objects are equal if all their attributes are equal.
     * Each implementation should only compare with its own type.
     *
     * @param ValueObjectInterface $other The value object to compare with
     * @return bool True if the value objects are equal, false otherwise
     */
    public function equals(ValueObjectInterface $other): bool;

    /**
     * Converts the value object to an associative array representation.
     * Useful for serialization, persistence, and data transfer.
     *
     * @return array<string, mixed> Array representation of the value object
     */
    public function toArray(): array;

    /**
     * Returns a string representation of the value object.
     * Useful for debugging and logging.
     *
     * @return string String representation of the value object
     */
    public function toString(): string;

    /**
     * Creates a value object instance from an associative array.
     * This is a factory method for deserialization.
     *
     * @param array<string, mixed> $data Array containing the value object data
     * @return static New instance of the value object
     */
    public static function fromArray(array $data): static;
}