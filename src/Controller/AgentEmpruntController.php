<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Entity\Reservation;
use App\Repository\EmpruntRepository;
use App\Repository\ReservationRepository;
use App\Repository\UserRepository;
use App\Service\EmpruntService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/agent')]
#[IsGranted('ROLE_AGENT')]
class AgentEmpruntController extends AbstractController
{
    #[Route('/reservations', name: 'agent_reservations', methods: ['GET'])]
    public function reservations(ReservationRepository $repo): Response
    {
        return $this->render('agent/reservations.html.twig', [
            'reservations' => $repo->findActives(),
        ]);
    }

    #[Route('/emprunts/nouveau/{id}', name: 'agent_emprunt_new', methods: ['POST'])]
    public function emprunter(Reservation $reservation, Request $request, EmpruntService $service): Response
    {
        if ($this->isCsrfTokenValid('emprunt'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $service->emprunter($reservation);
                $this->addFlash('success', 'Emprunt enregistré.');
            } catch (\DomainException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->redirectToRoute('agent_reservations');
    }

    #[Route('/emprunts', name: 'agent_emprunts', methods: ['GET'])]
    public function emprunts(EmpruntRepository $repo): Response
    {
        return $this->render('agent/emprunts.html.twig', [
            'emprunts' => $repo->findAllOrdered(),
            'titre' => 'Historique des emprunts et retours',
        ]);
    }

    #[Route('/emprunts/non-retournes', name: 'agent_non_retournes', methods: ['GET'])]
    public function nonRetournes(EmpruntRepository $repo): Response
    {
        return $this->render('agent/emprunts.html.twig', [
            'emprunts' => $repo->findNonRetournes(),
            'titre' => 'Livres non retournés',
        ]);
    }

    #[Route('/emprunts/{id}/retour', name: 'agent_emprunt_retour', methods: ['POST'])]
    public function retour(Emprunt $emprunt, Request $request, EmpruntService $service): Response
    {
        if ($this->isCsrfTokenValid('retour'.$emprunt->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $service->retourner($emprunt);
                $this->addFlash('success', 'Retour enregistré.');
            } catch (\DomainException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->redirectToRoute('agent_non_retournes');
    }

    #[Route('/utilisateurs', name: 'agent_utilisateurs', methods: ['GET'])]
    public function utilisateurs(UserRepository $repo): Response
    {
        return $this->render('agent/utilisateurs.html.twig', [
            'users' => $repo->findBy([], ['nom' => 'ASC']),
        ]);
    }
}