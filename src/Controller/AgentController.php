<?php

namespace App\Controller;

use App\Entity\EmailRelance;
use App\Entity\Reservation;
use App\Repository\EmailRelanceRepository;
use App\Repository\EmpruntRepository;
use App\Repository\LivreRepository;
use App\Repository\ReservationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/agent')]
class AgentController extends AbstractController
{
    #[Route('', name: 'agent_dashboard')]
    public function dashboard(
        LivreRepository $livres,
        EmpruntRepository $emprunts,
        ReservationRepository $reservations,
        UserRepository $users,
        EmailRelanceRepository $relances,
    ): Response {
        $retards = $emprunts->findEnRetard();

        return $this->render('agent/dashboard.html.twig', [
            'nbLivres'       => $livres->count([]),
            'nbEnCours'      => $emprunts->count(['dateRetourEffective' => null]),
            'nbRetards'      => count($retards),
            'nbReservations' => $reservations->count(['statut' => Reservation::STATUT_ACTIVE]),
            'nbUsers'        => $users->count([]),
            'nbBrouillons'   => $relances->count(['statut' => EmailRelance::STATUT_BROUILLON]),
            'retards'        => array_slice($retards, 0, 5),
        ]);
    }
}