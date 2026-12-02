<?php

namespace App\Controller;

use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(LivreRepository $livres): Response
    {
        if ($this->isGranted('ROLE_AGENT')) {
            return $this->redirectToRoute('agent_dashboard');
        }
        if ($this->isGranted('ROLE_ETUDIANT')) {
            return $this->redirectToRoute('etudiant_livres');
        }

        return $this->render('home/index.html.twig', [
            'derniers' => $livres->findBy([], ['id' => 'DESC'], 3),
            'nbLivres' => $livres->count([]),
        ]);
    }
}