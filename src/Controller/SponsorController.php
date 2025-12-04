<?php

namespace App\Controller;

use App\Entity\Sponsor;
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

    #[Route('sponsor/{id}', name: 'app_sponsor_show')]
    public function show(Sponsor $sponsor): Response
    {
        return $this->render('sponsor/show.html.twig', ['sponsor' => $sponsor]);
    }
}
