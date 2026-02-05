<?php
declare(strict_types=1);

namespace App\Like\Repository;

use App\Like\Entity\Like;
use App\Photo\Entity\Photo;
use App\User\Entity\User;

interface LikeRepositoryInterface
{
    public function unlikePhoto(Photo $photo, User $user): void;

    public function hasUserLikedPhoto(Photo $photo, User $user): bool;

    public function createLike(Photo $photo, User $user): Like;

    public function updatePhotoCounter(Photo $photo, int $increment): void;
}