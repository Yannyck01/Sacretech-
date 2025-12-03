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
}