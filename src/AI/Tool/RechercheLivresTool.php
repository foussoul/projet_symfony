<?php

namespace App\AI\Tool;

use App\Repository\LivreRepository;
use App\Service\ReservationService;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool('rechercher_livres', 'Cherche des livres du catalogue par mot-clé (titre, catégorie, auteur) et indique leur disponibilité.')]
final class RechercheLivresTool
{
    public function __construct(
        private LivreRepository $repo,
        private ReservationService $service,
    ) {
    }

    /**
     * @param string $motCle Un seul mot-clé simple (ex: "roman", "Hugo", "informatique")
     */
    public function __invoke(string $motCle): array
    {
        $out = [];
        foreach ($this->repo->findByKeywords($motCle) as $l) {
            $out[] = [
                'titre'       => $l->getTitre(),
                'auteurs'     => implode(', ', array_map(fn ($a) => $a->getPrenom().' '.$a->getNom(), $l->getAuteurs()->toArray())),
                'categorie'   => $l->getCategorie()?->getDesignation(),
                'pages'       => $l->getNbPages(),
                'disponibles' => $this->service->disponibles($l),
            ];
        }

        return $out;
    }
}