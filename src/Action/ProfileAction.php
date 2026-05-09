<?php

namespace App\Action;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ProfileAction extends BaseAction
{
    public function __invoke(Request $request, Response $response): Response
    {
        $userId = $this->session->get('user_id');
        
        // Получаем данные пользователя из репозитория
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            // Если пользователь удален из хранилища,
            // но сессия жива - разлогиниваем
            $this->session->clear();
            return $response
                ->withHeader('Location', '/')
                ->withStatus(302);
        }

        // Данные пользователя в шаблон передаем без пароля
        $safeUser = $this->userRepository->getUserWithoutPassword($user);

        return $this->twig->render($response, 'profile.html.twig', [
            'user' => $safeUser
        ]);
    }
}