<?php

namespace App\AI\Tool;

use App\Repository\EmpruntRepository;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool('emprunts_en_retard', 'Liste les emprunts en retard (id, lecteur, email, livre, date prévue, jours de retard).')]
final class EmpruntsEnRetardTool
{
    public function __construct(private EmpruntRepository $repo)
    {
    }

    public function __invoke(): array
    {
        $now = new \DateTimeImmutable();
        $out = [];
        foreach ($this->repo->findEnRetard() as $e) {
            $out[] = [
                'emprunt_id'   => $e->getId(),
                'lecteur'      => $e->getUser()->getPrenom().' '.$e->getUser()->getNom(),
                'email'        => $e->getUser()->getEmail(),
                'livre'        => $e->getLivre()->getTitre(),
                'date_prevue'  => $e->getDateRetourPrevue()->format('d/m/Y'),
                'jours_retard' => (int) $e->getDateRetourPrevue()->diff($now)->days,
            ];
        }

        return $out;
    }
}