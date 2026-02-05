<?php

declare(strict_types=1);

namespace App\Photo\Repository;

use App\Photo\Entity\Photo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
    public function findAllWithUsersAndUserLike(?int $userId = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.user', 'u')
            ->addSelect('u')
            ->orderBy('p.id', 'ASC');

        if ($userId !== null) {
            $qb->leftJoin('App\Like\Entity\Like', 'l', 'WITH', 'l.photo = p AND l.user = :userId')
               ->addSelect('CASE WHEN l.id IS NOT NULL THEN 1 ELSE 0 END as userHasLiked')
               ->setParameter('userId', $userId);
        } else {
            $qb->addSelect('0 as userHasLiked');
        }

        return array_map(function ($row) {
            /** @var Photo $photo */
            $photo = $row[0];
            $photo->setUserHasLiked((bool) $row['userHasLiked']);
            return $photo;
        }, $qb->getQuery()->getResult());
    }
}
