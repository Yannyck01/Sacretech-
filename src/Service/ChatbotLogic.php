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
        $message = mb_strtolower($message);
        $userId = $user ? $user->getId() : null;
        $replies = [];
        $buttons = [];

        if (str_contains($message, 'mot de passe') || str_contains($message, 'mdp')) {
            if (!$userId) {
                $replies[] = "Connectez-vous pour gérer votre profil.";
                $buttons[] = ['label' => 'Se connecter', 'url' => $this->urlGenerator->generate('app_login')];
            } else {
                $replies[] = "Gestion de votre compte (ID: $userId) :";
                $buttons[] = ['label' => 'Mon profil', 'url' => $this->urlGenerator->generate('app_member_show', ['id' => $userId])];
                $buttons[] = ['label' => 'Modifier MDP', 'url' => $this->urlGenerator->generate('app_member_edit', ['id' => $userId])];
            }
        }

        if ($this->match($message, ['inscription', 'inscrire', 'participer', 'rejoindre'])) {
            $replies[] = "Consultez nos événements pour vous inscrire.";
            $buttons[] = ['label' => "Événements", 'url' => $this->urlGenerator->generate('app_event')];
        }

        if ($this->match($message, ['désinscrire', 'desinscription', 'annuler'])) {
            $replies[] = "Pour annuler, allez sur la page de l'événement.";
            $buttons[] = ['label' => "Mes événements", 'url' => $this->urlGenerator->generate('app_event')];
        }

        if ($this->match($message, ['apéro', 'apero', 'boire', 'verre'])) {
            $replies[] = "Voici les prochains apéros :";
            $buttons[] = ['label' => 'Voir les Apéros', 'url' => $this->urlGenerator->generate('app_event', ['type' => 'Apéro'])];
        }

        if ($this->match($message, ['meetup', 'meetups', 'conférence', 'tech'])) {
            $replies[] = "Voici nos Meetups techniques :";
            $buttons[] = ['label' => 'Voir les Meetups', 'url' => $this->urlGenerator->generate('app_event', ['type' => 'Meetup'])];
        }

        if ($this->match($message, ['connexion', 'connecter'])) {
            $buttons[] = ['label' => 'Connexion', 'url' => $this->urlGenerator->generate('app_login')];
        }

        if ($this->match($message, ['déconnexion', 'deconnecter'])) {
            $buttons[] = ['label' => 'Déconnexion', 'url' => $this->urlGenerator->generate('app_logout')];
        }

        if ($this->match($message, ['avis', 'feedback', 'noter'])) {
            $replies[] = "Laissez un avis sur nos événements passés.";
            $buttons[] = ['label' => 'Événements', 'url' => $this->urlGenerator->generate('app_event')];
        }

        if (empty($replies) && empty($buttons)) {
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
                    ['label' => "S'inscrire à l'événement", 'url' => $this->urlGenerator->generate('app_event')],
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
