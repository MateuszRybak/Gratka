<?php

declare(strict_types=1);

namespace App\User\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class PhoenixApiService
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $phoenixBaseUrl
    ) {
    }

    /**
     * @return array<int, array{id: int, image_url: string, description: string|null, location: string|null, camera: string|null}>
     * @throws \Exception
     */
    public function getPhotos(string $token): array
    {
        try {
            $response = $this->httpClient->request('GET', $this->phoenixBaseUrl . '/api/photos', [
                'headers' => [
                    'access-token' => $token,
                ],
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode === 401) {
                throw new \Exception('Invalid Phoenix API token');
            }

            if ($statusCode !== 200) {
                throw new \Exception('Failed to fetch photos from Phoenix API');
            }

            $data = $response->toArray();

            return $data['photos'] ?? [];
        } catch (TransportExceptionInterface $e) {
            throw new \Exception('Failed to connect to Phoenix API: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
