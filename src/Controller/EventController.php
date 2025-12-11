<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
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

    #[Route('/event/{id}',
        name: 'app_event_show',
        requirements: ['eventId' => '\d+'])]
    public function show(Event $event): Response
    {
        return $this->render('event/show.html.twig', [
            'event' => $event,
        ]);
    }
}
