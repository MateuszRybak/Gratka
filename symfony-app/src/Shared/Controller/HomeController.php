<?php

declare(strict_types=1);

namespace App\Shared\Controller;

use App\Photo\Repository\PhotoRepositoryInterface;
use App\User\Repository\UserRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        Request $request,
        PhotoRepositoryInterface $photoRepository,
        UserRepositoryInterface $userRepository
    ): Response
    {
        $session = $request->getSession();
        $userId = $session->get('user_id');

        // Get filter parameters from query string
        $location = $request->query->get('location');
        $camera = $request->query->get('camera');
        $description = $request->query->get('description');
        $takenAt = $request->query->get('taken_at');
        $username = $request->query->get('username');

        $photos = $photoRepository->findAllWithUsersAndUserLike(
            $userId,
            $location,
            $camera,
            $description,
            $takenAt,
            $username
        );

        $currentUser = null;
        $userLikes = [];

        if ($userId) {
            $currentUser = $userRepository->find($userId);
        }

        return $this->render('home/index.html.twig', [
            'photos' => $photos,
            'currentUser' => $currentUser,
            'userLikes' => $userLikes,
            'filters' => [
                'location' => $location,
                'camera' => $camera,
                'description' => $description,
                'taken_at' => $takenAt,
                'username' => $username,
            ],
        ]);
    }
}
