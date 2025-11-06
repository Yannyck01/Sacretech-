<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event', name: 'app_event')]
    public function index(): Response
    {
        return $this->render('event/index.html.twig');
    }
/*
    #[Route('/event/{id}', name: 'app_event_show')]
    public function show(int $id): Response
    {
        return $this->render('event/show.html.twig', [
            'event' => ,
        ]);
    }
*/
}
