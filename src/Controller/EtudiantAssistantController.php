<?php

namespace App\Controller;

use App\Service\RecommandationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/etudiant/assistant')]
#[IsGranted('ROLE_ETUDIANT')]
class EtudiantAssistantController extends AbstractController
{
    #[Route('', name: 'etudiant_assistant', methods: ['GET', 'POST'])]
    public function index(Request $request, RecommandationService $service): Response
    {
        $demande = null;
        $reponse = null;

        if ($request->isMethod('POST')
            && $this->isCsrfTokenValid('assistant', $request->getPayload()->getString('_token'))) {
            $demande = trim($request->getPayload()->getString('demande'));

            if ($demande === '' || mb_strlen($demande) > 500) {
                $this->addFlash('danger', 'Écris une demande de 1 à 500 caractères.');
            } else {
                try {
                    set_time_limit(120);
                    $reponse = $service->recommander($demande);
                } catch (\Throwable $e) {
                    $this->addFlash('danger', "L'assistant est indisponible pour le moment. Réessaie dans un instant.");
                }
            }
        }

        return $this->render('etudiant/assistant.html.twig', [
            'demande' => $demande,
            'reponse' => $reponse,
        ]);
    }
}