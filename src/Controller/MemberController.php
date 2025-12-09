<?php

namespace App\Controller;

use App\Entity\Member;
use App\Form\MemberType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

final class MemberController extends AbstractController
{
    # Liste des membres
    #[Route('/member', name: 'app_member_index')]
    public function index(): Response
    {
        return $this->render('member/index.html.twig');
    }

    # Création d'un nouveau membre
    #[Route('/member/new', name: 'app_member_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $member = new Member();
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($member);
            $entityManager->flush();

            return $this->redirectToRoute('app_member_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('member/new.html.twig', [
            'member' => $member,
            'form' => $form,
        ]);
    }

    # Détails d'un membre
    #[Route('/member/{id}', name: 'app_member_show')]
    public function show(Member $member): Response
    {
        return $this->render('member/show.html.twig', 
        [
            'member' => $member,
        ]);
    }

    # Édition d'un membre existant
    #[Route('/member/{id}/edit', name: 'app_member_edit')]
    public function edit(int $id): Response
    {
        // Logique pour afficher le formulaire d'édition du membre par son ID
        return $this->render('member/edit.html.twig',
        [
            'memberId' => $id,
        ]);
    }
}