<?php

declare(strict_types=1);

namespace App\User\Controller;

use App\Photo\Entity\Photo;
use App\User\Repository\UserRepositoryInterface;
use App\User\Service\PhoenixApiService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'profile')]
    public function profile(Request $request, UserRepositoryInterface $userRepository): Response
    {
        $session = $request->getSession();
        $userId = $session->get('user_id');

        if (!$userId) {
            return $this->redirectToRoute('home');
        }

        $user = $userRepository->find($userId);

        if (!$user) {
            $session->clear();
            return $this->redirectToRoute('home');
        }

        return $this->render('profile/index.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/profile/update-token', name: 'profile_update_token', methods: ['POST'])]
    public function updateToken(
        Request $request,
        UserRepositoryInterface $userRepository,
        EntityManagerInterface $em
    ): Response {
        $session = $request->getSession();
        $userId = $session->get('user_id');

        if (!$userId) {
            $this->addFlash('error', 'You must be logged in to update settings.');
            return $this->redirectToRoute('home');
        }

        $user = $userRepository->find($userId);

        if (!$user) {
            $this->addFlash('error', 'User not found.');
            return $this->redirectToRoute('home');
        }

        $token = $request->request->get('phoenix_api_token');
        $user->setPhoenixApiToken($token);

        $em->persist($user);
        $em->flush();

        $this->addFlash('success', 'Phoenix API token has been updated successfully.');

        return $this->redirectToRoute('profile');
    }

    #[Route('/profile/import-photos', name: 'profile_import_photos', methods: ['POST'])]
    public function importPhotos(
        Request $request,
        UserRepositoryInterface $userRepository,
        PhoenixApiService $phoenixApiService,
        EntityManagerInterface $em
    ): Response {
        $session = $request->getSession();
        $userId = $session->get('user_id');

        if (!$userId) {
            $this->addFlash('error', 'You must be logged in to import photos.');
            return $this->redirectToRoute('home');
        }

        $user = $userRepository->find($userId);

        if (!$user) {
            $this->addFlash('error', 'User not found.');
            return $this->redirectToRoute('home');
        }

        $token = $user->getPhoenixApiToken();

        if (!$token) {
            $this->addFlash('error', 'Please configure your Phoenix API token first.');
            return $this->redirectToRoute('profile');
        }

        try {
            $photos = $phoenixApiService->getPhotos($token);

            $importedCount = 0;
            $skippedCount = 0;
            $photoRepository = $em->getRepository(Photo::class);

            foreach ($photos as $photoData) {
                $imageUrl = $photoData['photo_url'];

                // Check if photo already exists for this user
                $existingPhoto = $photoRepository->findOneBy([
                    'imageUrl' => $imageUrl,
                    'user' => $user
                ]);

                if ($existingPhoto) {
                    $skippedCount++;
                    continue;
                }

                // Import new photo
                $photo = new Photo();
                $photo->setImageUrl($imageUrl);
                $photo->setDescription($photoData['description'] ?? null);
                $photo->setLocation($photoData['location'] ?? null);
                $photo->setCamera($photoData['camera'] ?? null);
                $photo->setUser($user);

                $em->persist($photo);
                $importedCount++;
            }

            $em->flush();

            if ($importedCount > 0 && $skippedCount > 0) {
                $this->addFlash('success', sprintf(
                    'Successfully imported %d photo(s) from Phoenix API! (%d already existed and were skipped)',
                    $importedCount,
                    $skippedCount
                ));
            } elseif ($importedCount > 0) {
                $this->addFlash('success', sprintf('Successfully imported %d photo(s) from Phoenix API!', $importedCount));
            } else {
                $this->addFlash('info', 'All photos from Phoenix API have already been imported.');
            }
        } catch (\Exception $e) {
            $this->addFlash('error', 'Failed to import photos: ' . $e->getMessage());
        }

        return $this->redirectToRoute('profile');
    }
}
