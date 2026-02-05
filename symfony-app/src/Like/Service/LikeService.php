<?php

declare(strict_types=1);

namespace App\Like\Service;

use App\Like\Repository\LikeRepositoryInterface;
use App\Photo\Entity\Photo;
use App\User\Entity\User;

class LikeService
{
    public function __construct(
        private LikeRepositoryInterface $likeRepository
    ) {}

    public function execute(Photo $photo, User $user): void
    {
        try {
            $this->likeRepository->createLike($photo, $user);
            $this->likeRepository->updatePhotoCounter($photo, 1);
        } catch (\Throwable $e) {
            throw new \Exception('Something went wrong while liking the photo');
        }
    }
}
