<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PagesController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->render('pages/accueil.html.twig', [
            'titre' => 'Bienvenue sur mon site',
        ]);
    }

    #[Route('/a-propos', name: 'a_propos')]
    public function aPropos(): Response
    {
        return $this->render('pages/a-propos.html.twig', [
            'titre'        => 'À propos',
            'competences'  => ['Symfony 7', 'React', 'Node.js', 'TypeScript', 'Docker'],
        ]);
    }

    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('pages/contact.html.twig', [
            'titre' => 'Contact',
            'email' => 'harry@example.com',
        ]);
    }
}