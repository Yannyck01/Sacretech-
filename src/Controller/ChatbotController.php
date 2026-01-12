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
        $contenuBrut = $request->getContent();
        $donnees = json_decode($contenuBrut, true);
        $monMessage = $donnees['message'] ?? '';  // valeur par default au cas où il n'y a pas de message ou un bug
        $user = $this->getUser(); // ajout du getUser pour pouvoir avoir l'id et le renvoyer surles page dedier
        $maReponse = $botLogic->analyze($monMessage, $user); // le bot reçois le message et reflechis à la reponse

        return $this->json($maReponse); // renvoi la reponse en brut ( en json )
    }
}
