<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\FeedbackRepository;
use App\Repository\RegistrationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FeedbackController extends AbstractController
{
    #[Route('/event/{id}/feedbacks', name: 'app_feedback')]
    public function index(Event $event, FeedbackRepository $feedbackRepository): Response
    {
        $feedbacks = $feedbackRepository->findFeedbacksByEvent(['event' => $event]);

        return $this->render('feedback/index.html.twig', [
            'controller_name' => 'FeedbackController',
            'event' => $event,
            'feedbacks' => $feedbacks,
        ]);
    }

    #[Route('/event/{id}/feedback', name: 'app_create_feedback')]
    public function create(Event $event, RegistrationRepository $registrationRepo): Response
    {
        $user = $this->getUser();
        $registration = $registrationRepo->findOneBy(['event' => $event, 'member' => $user]);

        if (!$registration) {
            return $this->render('/feedback/error.html.twig', [
                'message' => 'Attention, il faut être connecté pour laisser un avis !',
                'event' => $event,
            ]);
        }

        return $this->render('feedback/create.html.twig', [
            'controller_name' => 'FeedbackController',
            'event' => $event,
        ]);
    }
}
