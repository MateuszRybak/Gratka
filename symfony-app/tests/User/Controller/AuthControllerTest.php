<?php

declare(strict_types=1);

namespace App\Tests\User\Controller;

use App\User\Controller\AuthController;
use App\User\Entity\AuthToken;
use App\User\Entity\User;
use App\User\Repository\AuthTokenRepository;
use App\User\Repository\UserRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AuthControllerTest extends TestCase
{
    private AuthController $controller;
    private UserRepositoryInterface $userRepository;
    private AuthTokenRepository $authTokenRepository;
    private UrlGeneratorInterface $urlGenerator;
    private Session $session;
    private RequestStack $requestStack;

    protected function setUp(): void
    {
        // Create mocks
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->authTokenRepository = $this->createMock(AuthTokenRepository::class);
        $this->urlGenerator = $this->createMock(UrlGeneratorInterface::class);

        // Create real session with mock storage
        $this->session = new Session(new MockArraySessionStorage());

        // Create request stack
        $this->requestStack = new RequestStack();

        // Create controller instance
        $this->controller = new AuthController();

        // Set up URL generator to return fake URLs
        $this->urlGenerator->method('generate')
            ->willReturnCallback(fn($route) => '/' . $route);

        // Mock container for controller
        $container = $this->createMock(\Psr\Container\ContainerInterface::class);
        $container->method('get')
            ->willReturnCallback(function ($id) {
                if ($id === 'router') {
                    return $this->urlGenerator;
                }
                if ($id === 'request_stack') {
                    return $this->requestStack;
                }
                return null;
            });
        $container->method('has')
            ->willReturn(true);

        $this->controller->setContainer($container);
    }

    public function testLoginWithValidCredentials(): void
    {
        // Create mock user
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn(1);
        $user->method('getUsername')->willReturn('testuser');

        // Create mock auth token
        $authToken = $this->createMock(AuthToken::class);
        $authToken->method('getUser')->willReturn($user);

        // Set up repository expectations
        $this->userRepository->expects($this->once())
            ->method('findByUsername')
            ->with('testuser')
            ->willReturn($user);

        $this->authTokenRepository->expects($this->once())
            ->method('findByToken')
            ->with('valid_token_123', 1)
            ->willReturn($authToken);

        // Create request with session
        $request = new Request();
        $request->setSession($this->session);
        $this->requestStack->push($request);

        // Call login method
        $response = $this->controller->login(
            'testuser',
            'valid_token_123',
            $this->authTokenRepository,
            $this->userRepository,
            $request
        );

        // Assert redirect response
        $this->assertInstanceOf(RedirectResponse::class, $response);

        // Assert session contains user data
        $this->assertEquals(1, $this->session->get('user_id'));
        $this->assertEquals('testuser', $this->session->get('username'));
    }

    public function testLoginWithInvalidUsername(): void
    {
        // Set up repository to return null (user not found)
        $this->userRepository->expects($this->once())
            ->method('findByUsername')
            ->with('nonexistent')
            ->willReturn(null);

        // Create request
        $request = new Request();
        $request->setSession($this->session);

        // Call login method
        $response = $this->controller->login(
            'nonexistent',
            'some_token',
            $this->authTokenRepository,
            $this->userRepository,
            $request
        );

        // Assert 404 response
        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
        $this->assertStringContainsString('User not found', $response->getContent());
    }

    public function testLoginWithInvalidToken(): void
    {
        // Create mock user
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn(2);

        // Set up repository to return user but no token
        $this->userRepository->expects($this->once())
            ->method('findByUsername')
            ->with('testuser2')
            ->willReturn($user);

        $this->authTokenRepository->expects($this->once())
            ->method('findByToken')
            ->with('invalid_token', 2)
            ->willReturn(null);

        // Create request
        $request = new Request();
        $request->setSession($this->session);

        // Call login method
        $response = $this->controller->login(
            'testuser2',
            'invalid_token',
            $this->authTokenRepository,
            $this->userRepository,
            $request
        );

        // Assert 401 response
        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode());
        $this->assertStringContainsString('Invalid token', $response->getContent());
    }

    public function testLoginWithValidUserButWrongToken(): void
    {
        // Create mock user
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn(3);

        // Set up repository to return user but no matching token
        $this->userRepository->expects($this->once())
            ->method('findByUsername')
            ->with('testuser3')
            ->willReturn($user);

        $this->authTokenRepository->expects($this->once())
            ->method('findByToken')
            ->with('wrong_token', 3)
            ->willReturn(null);

        // Create request
        $request = new Request();
        $request->setSession($this->session);

        // Call login method
        $response = $this->controller->login(
            'testuser3',
            'wrong_token',
            $this->authTokenRepository,
            $this->userRepository,
            $request
        );

        // Assert 401 response
        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $response->getStatusCode());
        $this->assertStringContainsString('Invalid token', $response->getContent());
    }

    public function testLogout(): void
    {
        // Set up session with logged in user
        $this->session->set('user_id', 4);
        $this->session->set('username', 'testuser4');

        // Create request with session
        $request = new Request();
        $request->setSession($this->session);
        $this->requestStack->push($request);

        // Verify user is logged in
        $this->assertEquals(4, $this->session->get('user_id'));
        $this->assertEquals('testuser4', $this->session->get('username'));

        // Perform logout
        $response = $this->controller->logout($request);

        // Assert redirect response
        $this->assertInstanceOf(RedirectResponse::class, $response);

        // Assert session is cleared
        $this->assertNull($this->session->get('user_id'));
        $this->assertNull($this->session->get('username'));
    }

    public function testLoginSetsFlashMessage(): void
    {
        // Create mock user and token
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn(5);
        $user->method('getUsername')->willReturn('testuser5');

        $authToken = $this->createMock(AuthToken::class);

        $this->userRepository->method('findByUsername')->willReturn($user);
        $this->authTokenRepository->method('findByToken')->willReturn($authToken);

        // Create request
        $request = new Request();
        $request->setSession($this->session);
        $this->requestStack->push($request);

        // Call login
        $this->controller->login(
            'testuser5',
            'flash_token',
            $this->authTokenRepository,
            $this->userRepository,
            $request
        );

        // Assert flash message exists
        $flashBag = $this->session->getFlashBag();
        $this->assertTrue($flashBag->has('success'));
        $messages = $flashBag->get('success');
        $this->assertStringContainsString('Welcome back, testuser5!', $messages[0]);
    }

    public function testLogoutSetsFlashMessage(): void
    {
        // Create request
        $request = new Request();
        $request->setSession($this->session);
        $this->requestStack->push($request);

        // Perform logout
        $this->controller->logout($request);

        // Assert flash message exists
        $flashBag = $this->session->getFlashBag();
        $this->assertTrue($flashBag->has('info'));
        $messages = $flashBag->get('info');
        $this->assertStringContainsString('You have been logged out successfully', $messages[0]);
    }
}
