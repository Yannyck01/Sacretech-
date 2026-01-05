<?php

namespace App\Service;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class ChatbotLogic
{
    private $urlGenerator;

    public function __construct(UrlGeneratorInterface $urlGenerator)
    {
        $this->urlGenerator = $urlGenerator;
    }

    public function analyze(string $message, ?UserInterface $user): array
    {
        $message = strtolower($message);
        $userId = $user ? $user->getId() : null;

        if (str_contains($message, 'mot de passe') || str_contains($message, 'mdp')) {
            if (!$userId) {
                return [
                    'reply' => 'Vous devez être connecté pour modifier votre profil.',
                    'buttons' => [['label' => 'Se connecter', 'url' => $this->urlGenerator->generate('app_login')]],
                ];
            }

            return [
                'reply' => "Voici les liens pour votre profil (ID: $userId) :",
                'buttons' => [
                    ['label' => 'Modifier mon mot de passe', 'url' => $this->urlGenerator->generate('app_member_edit', ['id' => $userId])],
                    ['label' => 'Voir mon profil', 'url' => $this->urlGenerator->generate('app_member_show', ['id' => $userId])],
                ],
            ];
        }

        if (str_contains($message, 'inscription') || str_contains($message, 'inscrire')) {
            return [
                'reply' => 'Vous pouvez vous inscrire à notre événement phare ici :',
                'buttons' => [
                    ['label' => "S'inscrire à l'événement", 'url' => $this->urlGenerator->generate('app_event_show', ['id' => 40])],
                ],
            ];
        }

        if (str_contains($message, 'connexion') || str_contains($message, 'connecter')) {
            return [
                'reply' => 'Gestion de votre compte :',
                'buttons' => [
                    ['label' => 'Se connecter', 'url' => $this->urlGenerator->generate('app_login')],
                    ['label' => 'Se déconnecter', 'url' => $this->urlGenerator->generate('app_logout')],
                ],
            ];
        }

        return [
            'reply' => "Désolé, je ne comprends pas. Tapez 'mdp', 'inscription' ou 'connexion'.",
            'buttons' => [],
        ];
    }
}
