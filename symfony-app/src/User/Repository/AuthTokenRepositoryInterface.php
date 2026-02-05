<?php

declare(strict_types=1);

namespace App\User\Repository;

use App\User\Entity\AuthToken;
use Doctrine\ORM\NonUniqueResultException;

interface AuthTokenRepositoryInterface
{
    /**
     * @throws NonUniqueResultException
     */
    public function findByToken(string $token, int $userId): AuthToken|null;
}