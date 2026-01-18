<?php

namespace App\Controller;

use App\Entity\Sponsor;
use App\Form\SponsorType;
use App\Repository\SponsorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SponsorController extends AbstractController
{
    #[Route('/sponsor', name: 'app_sponsor')]
    public function index(SponsorRepository $sponsorRepository, #[MapQueryParameter('search')] string $searchSponsor = ''): Response
    {
        $sponsors = $sponsorRepository->searchSponsor($searchSponsor);

        return $this->render('sponsor/index.html.twig', ['sponsors' => $sponsors, 'searchSponsor' => $searchSponsor]);
    }

    #[IsGranted('ROLE_ORGANISER')]
    #[Route('sponsor/new', name: 'app_sponsor_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sponsor = new Sponsor();

        $form = $this->createForm(SponsorType::class, $sponsor);
        $uploadedFile = $form->get('logo')->getData();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $sponsor = $form->getData();
            if ($uploadedFile) {
                $logoContent = file_get_contents($uploadedFile->getPathname());

                $sponsor->setLogo($logoContent);
            }

            $entityManager->persist($sponsor);
            $entityManager->flush();

            return $this->redirectToRoute('app_sponsor_show', ['id' => $sponsor->getId()]);
        }

        return $this->render('sponsor/new.html.twig', ['form' => $form, 'sponsor' => $sponsor]);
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
    #[IsGranted('ROLE_ORGANISER')]
    #[Route('sponsor/{id}/edit', name: 'app_sponsor_edit')]
    public function edit(Request $request, Sponsor $sponsor, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SponsorType::class, $sponsor);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFile = $form->get('logo')->getData();
            $sponsor = $form->getData();
            if ($uploadedFile) {
                $logoContent = file_get_contents($uploadedFile->getPathname());

                $sponsor->setLogo($logoContent);
            }

            $entityManager->flush();

            return $this->render('sponsor/show.html.twig', ['sponsor' => $sponsor]);
        }

        return $this->render('sponsor/edit.html.twig', ['form' => $form, 'sponsor' => $sponsor]);
    }

    #[IsGranted('ROLE_ORGANISER')]
    #[Route('sponsor/{id}/delete', name: 'app_sponsor_delete')]
    public function delete(Request $request, Sponsor $sponsor, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class)
            ->add('cancel', SubmitType::class)
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->get('delete')->isClicked()) {
                $entityManager->remove($sponsor);
                $entityManager->flush();

                return $this->redirectToRoute('app_sponsor');
            }

            return $this->redirectToRoute('app_sponsor_show', ['id' => $sponsor->getId()]);
        }

        return $this->render('sponsor/delete.html.twig', ['sponsor' => $sponsor, 'form' => $form]);
    }
}
