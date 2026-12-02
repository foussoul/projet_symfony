<?php

namespace App\DataFixtures;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Editeur;
use App\Entity\Livre;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $om): void
    {
        // Utilisateurs
        $agent = (new User())
            ->setEmail('agent@biblio.tn')
            ->setNom('Ben Ali')
            ->setPrenom('Sami')
            ->setRoles(['ROLE_AGENT']);
        $agent->setPassword($this->hasher->hashPassword($agent, 'agent123'));
        $om->persist($agent);

        foreach ([['Trabelsi', 'Amine', 'etudiant1@biblio.tn'], ['Gharbi', 'Sarra', 'etudiant2@biblio.tn']] as [$nom, $prenom, $email]) {
            $e = (new User())
                ->setEmail($email)
                ->setNom($nom)
                ->setPrenom($prenom)
                ->setRoles(['ROLE_ETUDIANT']);
            $e->setPassword($this->hasher->hashPassword($e, 'etu123'));
            $om->persist($e);
        }

        // Catégories
        $categories = [];
        foreach (['Informatique' => 'Livres techniques', 'Roman' => 'Littérature', 'Sciences' => 'Maths et physique'] as $des => $desc) {
            $c = (new Categorie())->setDesignation($des)->setDescription($desc);
            $om->persist($c);
            $categories[] = $c;
        }

        // Éditeurs
        $editeurs = [];
        foreach ([['Eyrolles', 'France'], ['Dunod', 'France'], ['Cérès', 'Tunisie']] as [$nom, $pays]) {
            $ed = (new Editeur())->setNomEditeur($nom)->setPays($pays)
                ->setAdresse('10 rue Exemple')->setTelephone('71000000');
            $om->persist($ed);
            $editeurs[] = $ed;
        }

        // Auteurs
        $auteurs = [];
        foreach ([['Hugo', 'Victor'], ['Camus', 'Albert'], ['Fowler', 'Martin'], ['Gamma', 'Erich']] as [$nom, $prenom]) {
            $a = (new Auteur())->setNom($nom)->setPrenom($prenom);
            $om->persist($a);
            $auteurs[] = $a;
        }

        // Livres
        $titres = ['Les Misérables', "L'Étranger", 'Refactoring', 'Design Patterns', 'Algèbre linéaire', 'La Peste'];
        foreach ($titres as $i => $titre) {
            $l = (new Livre())
                ->setTitre($titre)
                ->setNbPages(150 + $i * 40)
                ->setDateEdition(new \DateTime('-' . ($i + 1) . ' years'))
                ->setNbExemplaires(3)
                ->setPrix(20 + $i * 5)
                ->setIsbn((string) (9780000000000 + $i))
                ->setEditeur($editeurs[$i % 3])
                ->setCategorie($categories[$i % 3])
                ->addAuteur($auteurs[$i % 4]);
            $om->persist($l);
        }

        $om->flush();
    }
}