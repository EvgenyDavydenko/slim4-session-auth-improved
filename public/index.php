<?php

use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Odan\Session\PhpSession;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$twig = Twig::create(__DIR__ . '/../templates', [
    'cache' => false,
    'auto_reload' => true,
]);
$app->add(TwigMiddleware::create($app, $twig));

$session = new PhpSession();
$app->add(function ($request, $handler) use ($session) {
    // Принудительный старт сессии, если она еще не запущена
    if (session_status() === PHP_SESSION_NONE) {
        $session->start(); 
    }
    return $handler->handle($request);
});

$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(true, false, false);


$userRepository = new \App\Repository\UserRepository();

$loginAction = new \App\Action\LoginAction($twig, $session, $userRepository);
$authAction = new \App\Action\AuthAction($twig, $session, $userRepository);

$profileAction = new \App\Action\ProfileAction($twig, $session, $userRepository);
$logoutAction = new \App\Action\LogoutAction($session);

$authMiddleware = new \App\Middleware\AuthMiddleware($session);


$app->get('/', function ($request, $response) use ($session) {
    if ($session->has('user_id')) {
        return $response->withHeader('Location', '/profile')->withStatus(302);
    }
    return $response->withHeader('Location', '/login')->withStatus(302);
});

$app->get('/login', $loginAction);
$app->post('/login', $authAction);

$app->get('/profile', $profileAction)->add($authMiddleware);
$app->get('/logout', $logoutAction)->add($authMiddleware);

$app->run();