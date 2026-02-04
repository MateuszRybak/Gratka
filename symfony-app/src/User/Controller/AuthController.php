<?php

declare(strict_types=1);

namespace App\User\Controller;

use App\User\Repository\AuthTokenRepository;
use App\User\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    #[Route('/auth/{username}/{token}', name: 'auth_login')]
    public function login(
        string $username,
        string $token,
        AuthTokenRepository $authTokenRepository,
        UserRepository $userRepository,
        Request $request
    ): Response {
        $tokenData = $authTokenRepository->findByToken($token);

        if (!$tokenData) {
            return new Response('Invalid token', 401);
        }

        $userData = $userRepository->findByUsername($username);

        if (!$userData) {
            return new Response('User not found', 404);
        }

        $session = $request->getSession();
        $session->set('user_id', $userData['id']);
        $session->set('username', $username);

        $this->addFlash('success', 'Welcome back, ' . $username . '!');

        return $this->redirectToRoute('home');
    }

    #[Route('/logout', name: 'logout')]
    public function logout(Request $request): Response
    {
        $session = $request->getSession();
        $session->clear();

        $this->addFlash('info', 'You have been logged out successfully.');

        return $this->redirectToRoute('home');
    }
}
