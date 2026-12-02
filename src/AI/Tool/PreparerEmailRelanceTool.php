<?php

namespace App\AI\Tool;

use App\Entity\EmailRelance;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool('preparer_email_relance', 'Enregistre un brouillon de mail de relance pour un emprunt en retard. N\'envoie RIEN : un humain doit valider.')]
final class PreparerEmailRelanceTool
{
    public function __construct(
        private EmpruntRepository $repo,
        private EntityManagerInterface $em,
    ) {
    }

    /**
     * @param int    $empruntId Identifiant de l'emprunt en retard
     * @param string $objet     Objet du mail
     * @param string $corps     Corps du mail, poli et personnalisé, en français
     */
    public function __invoke(int $empruntId, string $objet, string $corps): string
    {
        $emprunt = $this->repo->find($empruntId);
        if (!$emprunt || $emprunt->isRetourne()) {
            return 'Emprunt introuvable ou déjà retourné.';
            $existant = $this->em->getRepository(EmailRelance::class)->findOneBy([
    'emprunt' => $emprunt,
    'statut'  => EmailRelance::STATUT_BROUILLON,
]);
if ($existant) {
    return 'Un brouillon existe déjà pour cet emprunt, rien à faire.';
}
        }

        $mail = (new EmailRelance())
            ->setEmprunt($emprunt)
            ->setObjet($objet)
            ->setCorps($corps)
            ->setStatut(EmailRelance::STATUT_BROUILLON)
            ->setDateCreation(new \DateTimeImmutable());
        $this->em->persist($mail);
        $this->em->flush();

        return 'Brouillon enregistré, en attente de validation humaine.';
    }
}