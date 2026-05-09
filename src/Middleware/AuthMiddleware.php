<?php
namespace App\Middleware;

use Odan\Session\SessionInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware
{
    public function __construct(
        private SessionInterface $session
    ) {}

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Если пользователь не авторизован
        // (сессия не содержит user_id)
        if (!$this->session->has('user_id')) {
            $response = new SlimResponse();

            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        return $handler->handle($request);
    }
}