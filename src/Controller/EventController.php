<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Registration;
use App\Form\EventType;
use App\Repository\EventRepository;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class EventController extends AbstractController
{
    #[Route('/event', name: 'app_event')]
    public function index(
        EventRepository $eventRepository,
        #[MapQueryParameter] string $search = '',
        #[MapQueryParameter] ?string $type = null,
    ): Response {
        $upcomingEvents = $eventRepository->findByFilters($search, $type);
        $pastEvents = $eventRepository->findByFilters($search, $type, false);

        return $this->render('event/index.html.twig', [
            'search' => $search,
            'type' => $type,
            'upcomingevents' => $upcomingEvents,
            'pastevents' => $pastEvents,
            'events' => $eventRepository->findAll(),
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

        $isFullAttempt = (bool) $this->container->get('request_stack')->getCurrentRequest()->query->get('full', false);

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'isRegistered' => $isRegistered, // On envoie l'info au Twig
            'isFullAttempt' => $isFullAttempt,
        ]);
    }

    #[Route('/event/{id}/register', name: 'app_event_register', requirements: ['id' => '\d+'])]
    public function register(Event $event, RegistrationRepository $regRepo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        // Vérifier si l'utilisateur est connecté
        if (!$user) {
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        // Vérifier s'il s'agit bien d'un Member ou Organiser
        if (!$user instanceof \App\Entity\Member) {
            throw $this->createAccessDeniedException('Utilisateur invalide.');
        }

        // Vérifier si membre déjà inscrit
        $existing = $regRepo->findOneBy([
            'event' => $event,
            'member' => $user,
        ]);

        if ($existing) {
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        // Vérifier si l'événement est complet
        if (null !== $event->getMaxNPeople() && count($event->getRegistrations()) >= $event->getMaxNPeople()) {
            return $this->redirectToRoute('app_event_show', [
                'id' => $event->getId(),
                'full' => true,
            ]);
        }

        // Création inscription
        $registration = new Registration();
        $registration->setEvent($event);
        $registration->setMember($user);
        $em->persist($registration);
        $em->flush();

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[Route('/event/{id}/unregister', name: 'app_event_unregister', requirements: ['id' => '\d+'])]
    public function unregister(Event $event, RegistrationRepository $regRepo, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        // Vérifie que l'utilisateur est connecté et valide
        if (!$user instanceof \App\Entity\Member) {
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        // Cherche si une inscription existe déjà
        $registration = $regRepo->findOneBy([
            'event' => $event,
            'member' => $user,
        ]);

        // Si oui, supprime l'inscription
        if ($registration) {
            $em->remove($registration);
            $em->flush();
        }

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }

    #[IsGranted('ROLE_ORGANISER')]
    #[Route('/event/{id}/update',
        requirements: ['id' => '\d+'])]
    public function update(
        Event $event,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        return $this->render(
            'event/update.html.twig',
            [
                'event' => $event,
                'form' => $form->createView(),
            ]
        );
    }

    #[IsGranted('ROLE_ORGANISER')]
    #[Route('/event/create')]
    public function create(
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($event);
            $em->flush();

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        return $this->render(
            'event/create.html.twig',
            [
                'event' => $event,
                'form' => $form->createView(),
            ]
        );
    }

    #[IsGranted('ROLE_ORGANISER')]
    #[Route('/event/{id}/delete',
        requirements: ['id' => '\d+'])]
    public function delete(
        Request $request,
        EntityManagerInterface $em,
        Event $event,
    ): Response {
        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class)
            ->add('cancel', SubmitType::class)
            ->getForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('delete')->isClicked()) {
                $em->remove($event);
                $em->flush();

                return $this->redirectToRoute('app_event');
            }

            return $this->redirectToRoute('app_event_show', [
                'id' => $event->getId(),
            ]);
        }

        return $this->render(
            'event/delete.html.twig', [
                'event' => $event,
                'form' => $form]
        );
    }

    #[Route('/event/calendar', name: 'app_event_calendar')]
    public function calendar(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll();
        $calendarEvents = [];

        foreach ($events as $event) {
            $calendarEvents[] = [
                'id' => $event->getId(),
                'title' => $event->getName(),
                'start' => $event->getDateEvent()->format('Y-m-d').'T'.$event->getStartTime()->format('H:i:s'),
                'end' => $event->getEndTime() ? $event->getDateEvent()->format('Y-m-d').'T'.$event->getEndTime()->format('H:i:s') : null,
                'url' => $this->generateUrl('app_event_show', ['id' => $event->getId()]),
                'classNames' => match ($event->getTypeEvent()->value ?? '') {
                    'apero' => ['event-apero'],
                    'meetup' => ['event-meetup'],
                    default => ['event-default'],
                },
                'borderColor' => 'transparent',
            ];
        }

        return $this->render('event/calendar.html.twig', [
            'events_json' => json_encode($calendarEvents),
        ]);
    }

    #[Route('/event/map/{id}', name: 'app_event_map', defaults: ['id' => null])]
    public function map(?int $id, EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll();

        $selectedEvent = $id
            ? $eventRepository->find($id)
            : ($events[0] ?? null);

        return $this->render('event/map.html.twig', [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
        ]);
    }


    #[Route('/event/api/list', name: 'app_event_api_list', methods: ['GET'])]
    public function getEventsJson(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll();
        $calendarEvents = [];

        foreach ($events as $event) {
            $calendarEvents[] = [
                'id' => $event->getId(),
                'title' => $event->getName(),
                'start' => $event->getDateEvent()->format('Y-m-d').'T'.$event->getStartTime()->format('H:i:s'),
                'end' => $event->getEndTime() ? $event->getDateEvent()->format('Y-m-d').'T'.$event->getEndTime()->format('H:i:s') : null,
                'url' => $this->generateUrl('app_event_show', ['id' => $event->getId()]),
            ];
        }

        return $this->json($calendarEvents);
    }
}
