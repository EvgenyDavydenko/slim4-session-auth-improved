<?php

namespace App\Action;

use Odan\Session\SessionInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class LogoutAction
{
    public function __construct(
        private SessionInterface $session
    ) {}

    public function __invoke(Request $request, Response $response): Response
    {
        $this->session->clear();

        return $response
            ->withHeader('Location', '/')
            ->withStatus(302);
    }
}