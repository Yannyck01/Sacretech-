<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
use App\Repository\RegistrationRepository; // AJOUT
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event', name: 'app_event')]
    public function index(
        EventRepository $eventRepository,
        #[MapQueryParameter] string $search = '',
    ): Response {
        $events = $eventRepository->search($search);

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'search' => $search,
        ]);
    }

    #[Route('/event/{id}', name: 'app_event_show', requirements: ['id' => '\d+'])]
    public function show(Event $event, RegistrationRepository $regRepo): Response
    {
        $user = $this->getUser();
        $isRegistered = false;

        if ($user) {
            // On vérifie si l'utilisateur est inscrit à cet événement
            $registration = $regRepo->findOneBy(['event' => $event, 'member' => $user]);
            if ($registration) {
                $isRegistered = true;
            }
        }

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'isRegistered' => $isRegistered, // On envoie l'info au Twig
        ]);
    }
}
