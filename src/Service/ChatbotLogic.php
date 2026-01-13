<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class ChatbotLogic
{
    private $client;
    private $apiKey;

    public function __construct(HttpClientInterface $client, string $geminiApiKey)
    {
        $this->client = $client;
        $this->apiKey = $geminiApiKey;
    }

    public function getResponse(string $question): string
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key='.$this->apiKey;

        $response = $this->client->request('POST', $url, [
            'json' => [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "Tu es l'assistant de la SAE SacreTech. Réponds de façon courte et polie. Ton but est d'aider les utilisateurs sur les événements tech. Voici la question : ".$question],
                        ],
                    ],
                ],
            ],
        ]);

        $data = $response->toArray();

        return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Désolé, je ne peux pas répondre pour le moment.';
    }
}

