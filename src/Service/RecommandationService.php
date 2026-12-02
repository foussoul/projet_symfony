<?php

namespace App\Service;

use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;

class RecommandationService
{
    public function __construct(private AgentInterface $recommandation)
    {
    }

    public function recommander(string $demande): string
    {
        $messages = new MessageBag(Message::ofUser($demande));

        return (string) $this->recommandation->call($messages)->getContent();
    }
}