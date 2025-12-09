<?php

namespace App\Controller;

use App\Entity\Sponsor;
use App\Form\SponsorType;
use App\Repository\SponsorRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SponsorController extends AbstractController
{
    #[Route('/sponsor', name: 'app_sponsor')]
    public function index(SponsorRepository $sponsorRepository): Response
    {
        $sponsors = $sponsorRepository->findBy([], ['name' => 'ASC']);

        return $this->render('sponsor/index.html.twig', ['sponsors' => $sponsors]);
    }

    #[Route('sponsor/{id}', name: 'app_sponsor_show')]
    public function show(Sponsor $sponsor): Response
    {
        return $this->render('sponsor/show.html.twig', ['sponsor' => $sponsor]);
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    #[Route('sponsor/new', name: 'app_sponsor_new')]
    public function new(Request $request, EntityManager $em): Response
    {
        $sponsor = new Sponsor();

        $form = $this->createForm(SponsorType::class, $sponsor);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid())
        {
            $sponsor = $form->getData();
            $em->persist($sponsor);
            $em->flush();

            $this->redirectToRoute('app_sponsor');
        }

        return $this->render('sponsor/new.html.twig', ['form' => $form->createView()]);
    }
}
