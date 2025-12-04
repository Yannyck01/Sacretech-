<?php

namespace App\Controller;

use App\Repository\SponsorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SponsorController extends AbstractController
{
    #[Route('/sponsor', name: 'app_sponsor')]
    public function index(SponsorRepository $sponsorRepository): Response
    {
        $sponsors = $sponsorRepository->findBy([], ['name' => 'ASC']);

        return $this->render('sponsor/index.html.twig', ['sponsorRepository' => $sponsors]);
    }
}
