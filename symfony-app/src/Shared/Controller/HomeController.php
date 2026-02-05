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
        $photos = $photoRepository->findAllWithUsersAndUserLike($userId);
        $currentUser = null;
        $userLikes = [];

        if ($userId) {
            $currentUser = $userRepository->find($userId);
        }

        return $this->render('home/index.html.twig', [
            'photos' => $photos,
            'currentUser' => $currentUser,
            'userLikes' => $userLikes,
        ]);
    }
}
