<?php

namespace App\Controller;

use App\Entity\ForumPost;
use App\Entity\ForumReport;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReportController extends AbstractController
{
    #[Route('/report', name: 'app_report', methods: ['POST'])]
    #[isGranted('ROLE_USER')]
    public function index(Request $request, ForumPost $post, EntityManagerInterface $entityManager): Response
    {
        $reason = $request->request->get('reason');

        if (!$reason) {
            $this->addFlash('danger', 'Veuillez préciser un motif.');
            return $this->redirectToRoute('app_forum_show', ['id' => $post->getTopic()->getId()]);
        }

        $report = new ForumReport();
        $report->setPost($post);
        $report->setAuthor($this->getUser());
        $report->setReason($reason);

        $entityManager->persist($report);
        $entityManager->flush();

        $this->addFlash('success', 'Merci pour votre message,
        vous nous aidez à rendre la communauté plus sûre');

        return $this->render('report/index.html.twig', [
            'controller_name' => 'ReportController',
        ]);
    }
}
