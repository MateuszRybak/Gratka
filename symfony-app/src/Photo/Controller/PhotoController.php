<?php

declare(strict_types=1);

namespace App\Photo\Controller;

use App\Like\Repository\LikeRepository;
use App\Like\Repository\LikeRepositoryInterface;
use App\Like\Service\LikeService;
use App\Photo\Entity\Photo;
use App\Photo\Repository\PhotoRepository;
use App\Photo\Repository\PhotoRepositoryInterface;
use App\User\Entity\User;
use App\User\Repository\UserRepository;
use App\User\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PhotoController extends AbstractController
{
    /**
     * @throws \Exception
     */
    #[Route('/photo/{id}/like', name: 'photo_like')]
    public function like(
        int $id,
        Request $request,
        LikeRepositoryInterface $likeRepository,
        LikeService $likeService,
        UserRepositoryInterface $userRepository,
        PhotoRepositoryInterface $photoRepository,
    ): Response {
        $session = $request->getSession();
        $userId = $session->get('user_id');

        if (!$userId) {
            $this->addFlash('error', 'You must be logged in to like photos.');
            return $this->redirectToRoute('home');
        }

        /** @var User|null $user */
        $user = $userRepository->find($userId);
        /** @var Photo|null $photo */
        $photo = $photoRepository->find($id);

        if (!$photo) {
            throw $this->createNotFoundException('Photo not found');
        }

        if ($likeRepository->hasUserLikedPhoto($photo, $user)) {
            $likeRepository->unlikePhoto($photo, $user);
            $this->addFlash('info', 'Photo unliked!');
        } else {
            $likeService->execute($photo, $user);
            $this->addFlash('success', 'Photo liked!');
        }

        return $this->redirectToRoute('home');
    }
}
