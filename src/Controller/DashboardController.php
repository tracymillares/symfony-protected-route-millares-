<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();

        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedException('Access Denied');
        }

        $message = $this->isGranted('ROLE_ADMIN')
            ? 'You are logged in as Admin. You have full access.'
            : 'You are logged in as Regular User. Limited access granted.';

        return $this->render('dashboard/index.html.twig', [
            'username' => $user->getUserIdentifier(),
            'message' => $message,
        ]);
    }
}
