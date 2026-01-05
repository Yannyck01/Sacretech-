<?php

namespace App\Service;

class ChatbotLogic
{
    public function analyze(string $message): array
    {
        $message = strtolower($message);

        // Si le message contient "mot de passe"
        if (str_contains($message, 'mot de passe') or str_contains($message, 'mdp') or str_contains($message, 'password') or str_contains($message, 'motdepasse')) {
            return [
                'reply' => 'Je peux vous aider. Que voulez-vous faire ?
                            Can I help you. What can i do for you ? ',
                'buttons' => ['Réinitialiser', 'Oublié', 'Changer'],
            ];
        }
        if (str_contains($message, 'inscription') or str_contains($message, 'inscrire')) {
            return [
                'reply' => 'Je peux vous aider. Que voulez-vous faire ?
                            Can I help you. What can i do for you ? ',
                'buttons' => ["'S'inscrire'", 'Desinscire'],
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
