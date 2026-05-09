<?php

namespace App\Action;

use App\Repository\UserRepository;
use Odan\Session\SessionInterface;
use Slim\Views\Twig;

abstract class BaseAction
{
    public function __construct(
        protected Twig $twig,
        protected SessionInterface $session,
        protected UserRepository $userRepository
    ) {}
}