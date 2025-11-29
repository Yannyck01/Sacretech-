<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrganiserController extends AbstractController
{
    #[Route('/organiser', name: 'app_organiser')]
    public function index(): Response
    {
        return $this->render('organiser/index.html.twig', [
            'controller_name' => 'OrganiserController',
        ]);
    }
}
