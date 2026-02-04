<?php

declare(strict_types=1);

namespace App\Photo\Controller;

use App\Like\Repository\LikeRepository;
use App\Like\Service\LikeService;
use App\Photo\Entity\Photo;
use App\Photo\Repository\PhotoRepository;
use App\User\Entity\User;
use App\User\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PhotoController extends AbstractController
{
    #[Route('/photo/{id}/like', name: 'photo_like')]
    public function like(
        int $id,
        Request $request,
        LikeRepository $likeRepository,
        LikeService $likeService,
        UserRepository $userRepository,
        PhotoRepository $photoRepository,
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

        $likeRepository->setUser($user);

        if (!$photo) {
            throw $this->createNotFoundException('Photo not found');
        }

        if ($likeRepository->hasUserLikedPhoto($photo)) {
            $likeRepository->unlikePhoto($photo);
            $this->addFlash('info', 'Photo unliked!');
        } else {
            $likeService->execute($photo);
            $this->addFlash('success', 'Photo liked!');
        }

        return $this->redirectToRoute('home');
    }
}
