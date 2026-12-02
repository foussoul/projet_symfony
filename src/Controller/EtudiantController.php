<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Entity\Reservation;
use App\Form\LivreSearchType;
use App\Repository\EmpruntRepository;
use App\Repository\LivreRepository;
use App\Repository\ReservationRepository;
use App\Service\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/etudiant')]
#[IsGranted('ROLE_ETUDIANT')]
class EtudiantController extends AbstractController
{
    #[Route('/livres', name: 'etudiant_livres', methods: ['GET'])]
    public function livres(Request $request, LivreRepository $repo, ReservationService $service): Response
    {
        $form = $this->createForm(LivreSearchType::class);
        $form->handleRequest($request);
        $d = $form->getData() ?? [];

        $livres = $repo->search(
            $d['q'] ?? null,
            $d['categorie'] ?? null,
            $d['auteur'] ?? null,
            $d['editeur'] ?? null,
        );

        $dispos = [];
        foreach ($livres as $livre) {
            $dispos[$livre->getId()] = $service->disponibles($livre);
        }

        return $this->render('etudiant/livres.html.twig', [
            'form' => $form,
            'livres' => $livres,
            'dispos' => $dispos,
        ]);
    }

    #[Route('/livres/{id}/reserver', name: 'etudiant_reserver', methods: ['POST'])]
    public function reserver(Livre $livre, Request $request, ReservationService $service): Response
    {
        if ($this->isCsrfTokenValid('reserver'.$livre->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $service->reserver($livre, $this->getUser());
                $this->addFlash('success', 'Livre réservé. Vous avez 24h pour venir le récupérer.');
            } catch (\DomainException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->redirectToRoute('etudiant_mes_reservations');
    }

    #[Route('/reservations', name: 'etudiant_mes_reservations', methods: ['GET'])]
    public function mesReservations(ReservationRepository $repo): Response
    {
        return $this->render('etudiant/reservations.html.twig', [
            'reservations' => $repo->findByUser($this->getUser()),
        ]);
    }

    #[Route('/reservations/{id}/annuler', name: 'etudiant_annuler', methods: ['POST'])]
    public function annuler(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }
        if ($this->isCsrfTokenValid('annuler'.$reservation->getId(), $request->getPayload()->getString('_token'))
            && $reservation->getStatut() === Reservation::STATUT_ACTIVE) {
            $reservation->setStatut(Reservation::STATUT_ANNULEE);
            $em->flush();
            $this->addFlash('success', 'Réservation annulée.');
        }

        return $this->redirectToRoute('etudiant_mes_reservations');
    }

    #[Route('/emprunts', name: 'etudiant_mes_emprunts', methods: ['GET'])]
    public function mesEmprunts(EmpruntRepository $repo): Response
    {
        return $this->render('etudiant/emprunts.html.twig', [
            'emprunts' => $repo->findByUser($this->getUser()),
        ]);
    }
}