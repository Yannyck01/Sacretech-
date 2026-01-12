<?php

// src/Controller/ChatbotController.php

namespace App\Controller;

use App\Service\ChatbotLogic;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ChatbotController extends AbstractController
{
    #[Route('/chatbot/ask', name: 'app_chatbot_ask', methods: ['POST'])]
    public function ask(Request $request, HttpClientInterface $httpClient): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = $data['message'] ?? 'Bonjour';
        $apiKey = $this->getParameter('kernel.gemini_api_key');

        $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent?key=' . $apiKey;

        try {
            $response = $httpClient->request('POST', $url, [
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => "Tu es l'assistant de Sacrée Tech. Réponds en 2 phrases max. Question : " . $userMessage]
                            ]
                        ]
                    ]
                ]
            ]);

            $result = $response->toArray();

            // 2. Extraction de la réponse
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                $aiText = $result['candidates'][0]['content']['parts'][0]['text'];
            } else {
                $aiText = "Je n'ai pas pu générer de réponse, mais je suis là pour vous aider !";
            }

            return new JsonResponse(['response' => $aiText]);

        } catch (\Exception $e) {
            // En cas d'erreur, on affiche le message pour comprendre ce qui bloque
            return new JsonResponse(['response' => "Désolé, j'ai une erreur : " . $e->getMessage()]);
        }
    }
}
