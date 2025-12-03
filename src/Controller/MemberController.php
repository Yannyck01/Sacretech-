<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MemberController extends AbstractController
{
    # Liste des membres
    #[Route('/member', name: 'app_member_index')]
    public function index(): Response
    {
        return $this->render('member/index.html.twig');
    }

    # Détails d'un membre
    #[Route('/member/{id}', name: 'app_member_show')]
    public function show(int $id): Response
    {
        // Logique pour récupérer les détails du membre par son ID
        return $this->render('member/show.html.twig', 
        [
            'memberId' => $id,
        ]);
    }

    # Création d'un nouveau membre
    #[Route('/member/new', name: 'app_member_new')]
    public function new(): Response
    {
        // Logique pour afficher le formulaire de création d'un nouveau membre
        return $this->render('member/new.html.twig');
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