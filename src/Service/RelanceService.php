<?php

namespace App\Service;

use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;

class RelanceService
{
    public function __construct(private AgentInterface $relance)
    {
    }

    public function lancer(): string
    {
        $messages = new MessageBag(
            Message::ofUser('Analyse les emprunts en retard et prépare un brouillon de relance pour chacun.'),
        );

        return (string) $this->relance->call($messages)->getContent();
    }
}