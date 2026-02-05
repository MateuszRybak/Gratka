<?php

declare(strict_types=1);

namespace App\Photo\Repository;

use App\Photo\Entity\Photo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class PhotoRepository extends ServiceEntityRepository implements PhotoRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Photo::class);
    }

    public function findAllWithUsers(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.user', 'u')
            ->addSelect('u')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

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
    ): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.user', 'u')
            ->addSelect('u')
            ->orderBy('p.id', 'ASC');

        // Apply filters
        $this->applyLocationFilter($qb, $location);
        $this->applyCameraFilter($qb, $camera);
        $this->applyDescriptionFilter($qb, $description);
        $this->applyTakenAtFilter($qb, $takenAt);
        $this->applyUsernameFilter($qb, $username);
        $this->applyUserLikeFilter($qb, $userId);

        $results = $qb->getQuery()->getResult();

        // Map userHasLiked to Photo objects
        return array_map(function ($row) {
            /** @var Photo $photo */
            $photo = $row[0];
            $photo->setUserHasLiked((bool) $row['userHasLiked']);
            return $photo;
        }, $results);
    }

    private function applyLocationFilter(QueryBuilder $qb, ?string $location): void
    {
        if ($location !== null && $location !== '') {
            $qb->andWhere('p.location LIKE :location')
               ->setParameter('location', '%' . $location . '%');
        }
    }

    private function applyCameraFilter(QueryBuilder $qb, ?string $camera): void
    {
        if ($camera !== null && $camera !== '') {
            $qb->andWhere('p.camera LIKE :camera')
               ->setParameter('camera', '%' . $camera . '%');
        }
    }

    private function applyDescriptionFilter(QueryBuilder $qb, ?string $description): void
    {
        if ($description !== null && $description !== '') {
            $qb->andWhere('p.description LIKE :description')
               ->setParameter('description', '%' . $description . '%');
        }
    }

    private function applyTakenAtFilter(QueryBuilder $qb, ?string $takenAt): void
    {
        if ($takenAt !== null && $takenAt !== '') {
            try {
                $startDate = new \DateTimeImmutable($takenAt . ' 00:00:00');
                $endDate = new \DateTimeImmutable($takenAt . ' 23:59:59');

                $qb->andWhere('p.takenAt >= :startDate AND p.takenAt <= :endDate')
                   ->setParameter('startDate', $startDate)
                   ->setParameter('endDate', $endDate);
            } catch (\Exception $e) {
                // Invalid date format, skip filter
            }
        }
    }

    private function applyUsernameFilter(QueryBuilder $qb, ?string $username): void
    {
        if ($username !== null && $username !== '') {
            // LEFT JOIN on user 'u' already exists from main query
            // Search in username, name, lastName, and full name (name + lastName)
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('LOWER(u.username)', 'LOWER(:username)'),
                    $qb->expr()->like('LOWER(u.name)', 'LOWER(:username)'),
                    $qb->expr()->like('LOWER(u.lastName)', 'LOWER(:username)'),
                    $qb->expr()->like('LOWER(CONCAT(u.name, \' \', u.lastName))', 'LOWER(:username)')
                )
            )
            ->setParameter('username', '%' . $username . '%', Types::STRING);
        }
    }

    private function applyUserLikeFilter(QueryBuilder $qb, ?int $userId): void
    {
        if ($userId !== null) {
            $qb->leftJoin('App\Like\Entity\Like', 'l', 'WITH', 'l.photo = p AND l.user = :userId')
               ->addSelect('CASE WHEN l.id IS NOT NULL THEN 1 ELSE 0 END as userHasLiked')
               ->setParameter('userId', $userId);
        } else {
            $qb->addSelect('0 as userHasLiked');
        }
    }
}
