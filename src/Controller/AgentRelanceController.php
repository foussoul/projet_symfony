<?php

namespace App\Controller;

use App\Entity\EmailRelance;
use App\Repository\EmailRelanceRepository;
use App\Service\RelanceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/agent/relances')]
#[IsGranted('ROLE_AGENT')]
class AgentRelanceController extends AbstractController
{
    #[Route('', name: 'agent_relances', methods: ['GET'])]
    public function index(EmailRelanceRepository $repo): Response
    {
        return $this->render('agent/relances.html.twig', [
            'relances' => $repo->findBy([], ['dateCreation' => 'DESC']),
        ]);
    }

    #[Route('/lancer', name: 'agent_relances_lancer', methods: ['POST'])]
public function lancer(Request $request, RelanceService $service, EmailRelanceRepository $repo): Response
{
    if ($this->isCsrfTokenValid('lancer', $request->getPayload()->getString('_token'))) {
        try {
            set_time_limit(120);
            $avant = $repo->count(['statut' => EmailRelance::STATUT_BROUILLON]);
            $service->lancer();
            $crees = $repo->count(['statut' => EmailRelance::STATUT_BROUILLON]) - $avant;
            $this->addFlash('success', $crees > 0
                ? "Analyse terminée : $crees nouveau(x) brouillon(s) à valider."
                : 'Analyse terminée : aucun nouveau brouillon (pas de retard, ou déjà traité).');
        } catch (\Throwable $e) {
            $this->addFlash('danger', "Erreur de l'agent IA : ".$e->getMessage());
        }
    }

    return $this->redirectToRoute('agent_relances');
}

    #[Route('/{id}/envoyer', name: 'agent_relances_envoyer', methods: ['POST'])]
    public function envoyer(EmailRelance $relance, Request $request, MailerInterface $mailer, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('envoyer'.$relance->getId(), $request->getPayload()->getString('_token'))
            && $relance->getStatut() === EmailRelance::STATUT_BROUILLON) {
            $mail = (new Email())
                ->from('foussoul.bahri27@gmail.com')
                ->to($relance->getEmprunt()->getUser()->getEmail())
                ->subject($relance->getObjet())
                ->text($relance->getCorps());
            try {
    $mailer->send($mail);
    $relance->setStatut(EmailRelance::STATUT_ENVOYE);
    $em->flush();
    $this->addFlash('success', 'E-mail envoyé.');
} catch (\Throwable $e) {
    $this->addFlash('danger', "Envoi impossible : ".$e->getMessage());
}
        }

        return $this->redirectToRoute('agent_relances');
    }

    #[Route('/{id}/rejeter', name: 'agent_relances_rejeter', methods: ['POST'])]
    public function rejeter(EmailRelance $relance, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('rejeter'.$relance->getId(), $request->getPayload()->getString('_token'))
            && $relance->getStatut() === EmailRelance::STATUT_BROUILLON) {
            $relance->setStatut(EmailRelance::STATUT_REJETE);
            $em->flush();
            $this->addFlash('success', 'Brouillon rejeté.');
        }

        return $this->redirectToRoute('agent_relances');
    }
   #[Route('/{id}/supprimer', name: 'agent_relances_supprimer', methods: ['POST'])]
public function supprimer(EmailRelance $relance, Request $request, EntityManagerInterface $em): Response
{
    if ($this->isCsrfTokenValid('supprimer'.$relance->getId(), $request->getPayload()->getString('_token'))) {
        if ($relance->getStatut() === EmailRelance::STATUT_BROUILLON) {
            $this->addFlash('danger', 'Un brouillon en attente doit être validé ou rejeté avant d\'être supprimé.');
        } else {
            $em->remove($relance);
            $em->flush();
            $this->addFlash('success', 'Mail supprimé.');
        }
    }

    return $this->redirectToRoute('agent_relances');
}

#[Route('/supprimer-traites', name: 'agent_relances_vider', methods: ['POST'])]
public function viderTraites(Request $request, EmailRelanceRepository $repo, EntityManagerInterface $em): Response
{
    if ($this->isCsrfTokenValid('vider', $request->getPayload()->getString('_token'))) {
        $traites = $repo->findBy(['statut' => [EmailRelance::STATUT_ENVOYE, EmailRelance::STATUT_REJETE]]);
        foreach ($traites as $r) {
            $em->remove($r);
        }
        $em->flush();
        $this->addFlash('success', count($traites).' mail(s) supprimé(s).');
    }

    return $this->redirectToRoute('agent_relances');
}
}