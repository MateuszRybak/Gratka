<?php

declare(strict_types=1);

namespace App\User\Repository;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

class AuthTokenRepository
{
    public function __construct(
        private readonly Connection $connection
    ) {
    }

    /**
     * @return array<string, mixed>|false
     * @throws Exception
     */
    public function findByToken(string $token): array|false
    {
        $sql = 'SELECT * FROM auth_tokens WHERE token = :token';

        $result = $this->connection->executeQuery($sql, [
            'token' => $token,
        ]);

        return $result->fetchAssociative();
    }
}