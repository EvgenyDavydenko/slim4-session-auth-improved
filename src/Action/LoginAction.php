<?php

namespace App\Action;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class LoginAction extends BaseAction
{
    public function __invoke(Request $request, Response $response): Response
    {
        // Если пользователь уже авторизован, редиректим его
        if ($this->session->get('user_id')) {
            return $response
                ->withHeader('Location', '/profile')
                ->withStatus(302);
        }

        return $this->twig->render($response, 'login.html.twig');
    }
}