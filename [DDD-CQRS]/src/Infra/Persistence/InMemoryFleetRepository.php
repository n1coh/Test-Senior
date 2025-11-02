<?php

declare(strict_types=1);

namespace App\Infra\Persistence;

use App\Domain\Entity\Fleet;
use App\Domain\Repository\FleetRepositoryInterface;

final class InMemoryFleetRepository implements FleetRepositoryInterface
{
    /** @var array<string, Fleet> */
    private array $fleets = [];

    public function findByUserId(string $userId): ?Fleet
    {
        return $this->fleets[$userId] ?? null;
    }

    public function save(Fleet $fleet): void
    {
        $this->fleets[$fleet->userId()] = $fleet;
    }
}