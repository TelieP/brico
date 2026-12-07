<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;

final class LogoutController
{
    #[Route('/logout', name: 'app_logout')]
    public function index(): never
    {
        throw new \LogicException('Cette route est interceptée par le pare-feu de sécurité.');
    }
}
