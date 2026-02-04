<?php

declare(strict_types=1);

namespace App\User\Repository;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

class UserRepository
{
    public function __construct(
        private readonly Connection $connection
    ) {
    }

    /**
     * @return array<string, mixed>|false
     * @throws Exception
     */
    public function findByUsername(string $username): array|false
    {
        $sql = 'SELECT * FROM users WHERE username = :username';

        $result = $this->connection->executeQuery($sql, [
            'username' => $username,
        ]);

        return $result->fetchAssociative();
    }
}
