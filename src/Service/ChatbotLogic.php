<?php

namespace App\Service;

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

        if (str_contains($message, 'connexion') or str_contains($message, 'se connecter') or str_contains($message, 'connect')) {
            return [
                'reply' => 'Je peux vous aider. Que voulez-vous faire ?
                            Can I help you. What can i do for you ? ',
                'buttons' => ['Se connecter', 'Deconnexion'],
            ];
        }

        // Réponse par défaut
        return [
            'reply' => "Je n'ai pas compris. Que voulez-vous faire ?.",
            'buttons' => [],
        ];
    }
}
