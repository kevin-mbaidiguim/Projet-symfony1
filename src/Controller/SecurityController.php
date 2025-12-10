<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

class SecurityController extends AbstractController
{
    #[Route(path: '/', name: 'app_home')]
    public function home(): RedirectResponse
    {
        // Redirige vers la liste des départements (connexion retirée)
        return $this->redirectToRoute('app_departement_list');
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Méthode laissée vide — Symfony gère le logout via le firewall
    }
}
