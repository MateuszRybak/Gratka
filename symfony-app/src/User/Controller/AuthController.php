<?php

declare(strict_types=1);

namespace App\User\Controller;

use App\User\Repository\AuthTokenRepository;
use App\User\Repository\UserRepositoryInterface;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\NonUniqueResultException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    /**
     * @throws Exception
     * @throws NonUniqueResultException
     */
    #[Route('/auth/{username}/{token}', name: 'auth_login')]
    public function login(
        string $username,
        string $token,
        AuthTokenRepository $authTokenRepository,
        UserRepositoryInterface $userRepository,
        Request $request
    ): Response {
        $user = $userRepository->findByUsername($username);

        if (!$user) {
            return new Response('User not found', 404);
        }

        $tokenData = $authTokenRepository->findByToken($token, $user->getId());

        if (!$tokenData) {
            return new Response('Invalid token', 401);
        }

        $session = $request->getSession();
        $session->set('user_id', $user->getId());
        $session->set('username', $username);

        $this->addFlash('success', 'Welcome back, ' . $username . '!');

        return $this->redirectToRoute('home');
    }

    #[Route('/logout', name: 'logout')]
    public function logout(Request $request): Response
    {
        $request->getSession()->clear();
        $this->addFlash('info', 'You have been logged out successfully.');

        return $this->redirectToRoute('home');
    }
}
