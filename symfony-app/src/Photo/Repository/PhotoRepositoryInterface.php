<?php

declare(strict_types=1);

namespace App\Photo\Repository;

use App\Photo\Entity\Photo;

interface PhotoRepositoryInterface
{
    /**
     * @return array<int, Photo>
     */
    public function findAllWithUsers(): array;

    /**
     * @return array<int, Photo>
     */
    public function findAllWithUsersAndUserLike(
        ?int $userId = null,
        ?string $location = null,
        ?string $camera = null,
        ?string $description = null,
        ?string $takenAt = null,
        ?string $username = null
    ): array;
}