<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Fleet;

interface FleetRepositoryInterface
{
    public function findByUserId(string $userId): ?Fleet;

    public function save(Fleet $fleet): void;
}