<?php

namespace App\Command;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:reservations:expire',
    description: 'Annule les réservations actives de plus de 24h',
)]
class ExpireReservationsCommand extends Command
{
    public function __construct(
        private ReservationRepository $repo,
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $expirees = $this->repo->findExpirees();
        foreach ($expirees as $r) {
            $r->setStatut(Reservation::STATUT_ANNULEE);
        }
        $this->em->flush();

        $io->success(count($expirees).' réservation(s) annulée(s).');

        return Command::SUCCESS;
    }
}