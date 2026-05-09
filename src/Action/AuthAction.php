<?php

namespace App\Action;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthAction extends BaseAction
{
    public function __invoke(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Валидация данных из формы
        if (empty($email) || empty($password)) {
            return $this->twig->render($response, 'login.html.twig', [
                'error' => 'Пожалуйста, заполните все поля'
            ])->withStatus(400);
        }

        // Ищем пользователя по email
        $user = $this->userRepository->findByEmail($email);

        // Проверяем наличие пользователя и валидность пароля
        if ($user && password_verify($password, $user['password'])) {
            // Сохраняем ID пользователя в сессии
            $this->session->set('user_id', $user['id']);
            
            return $response
                ->withHeader('Location', '/profile')
                ->withStatus(302);
        }

        // Ошибка авторизации
        return $this->twig->render($response, 'login.html.twig', [
            'error' => 'Неверный Email или пароль'
        ])->withStatus(401);
    }
}