<?php

declare(strict_types=1);

namespace App\User\Repository;

use App\User\Entity\AuthToken;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class AuthTokenRepository extends ServiceEntityRepository implements AuthTokenRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AuthToken::class);
    }

    /**
     * @param string $token
     * @param int $userId
     * @return AuthToken|null
     * @throws NonUniqueResultException
     */
    public function findByToken(string $token, int $userId): AuthToken|null
    {
        return $this->createQueryBuilder('au')
            ->where('au.token = :token')
            ->andWhere('au.user = :userId')
            ->setParameter('token', $token)
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getOneOrNullResult();
    }
}