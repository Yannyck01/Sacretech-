<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Feedback;
use App\Form\FeedbackType;
use App\Repository\FeedbackRepository;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FeedbackController extends AbstractController
{
    #[Route('/event/{id}/feedback', name: 'app_create_feedback', methods: ['GET', 'POST'])]
    public function create(
        Event $event,
        Request $request,
        RegistrationRepository $regRepo,
        FeedbackRepository $feedbackRepo,
        EntityManagerInterface $em,
    ): Response {
        if (!$this->getUser()) {
            return $this->render('feedback/error.html.twig', ['event' => $event]);
        }

        $registration = $regRepo->findOneBy([
            'event' => $event,
            'member' => $this->getUser(),
        ]);

        if (!$registration) {
            $this->addFlash('error', 'Vous devez être inscrit pour laisser un avis.');

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        // On cherche si un avis existe déjà pour cette inscription
        $feedback = $feedbackRepo->findOneBy(['registration' => $registration]);

        if ($feedback) {
            // On affiche l'info uniquement si l'utilisateur arrive sur la page (GET)
            if ($request->isMethod('GET')) {
                $this->addFlash('info', 'Vous modifiez votre avis existant.');
            }
        } else {
            $feedback = new Feedback();
            $feedback->setRegistration($registration);
        }

        $form = $this->createForm(FeedbackType::class, $feedback);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $feedback->setDate(new \DateTime());
            $em->persist($feedback);
            $em->flush();

            // On prépare le message ici
            $this->addFlash('success', 'Votre avis a bien été mis à jour !');

            // On redirige vers la page de l'événement (là où il y a la liste)
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        return $this->render('feedback/create.html.twig', [
            'event' => $event,
            'form' => $form->createView(),
            'feedback' => $feedback,
        ]);
    }

    #[Route('/feedback/{id}/edit', name: 'app_feedback_edit', methods: ['GET', 'POST'])]
    public function edit(Feedback $feedback, Request $request, EntityManagerInterface $em): Response
    {
        // Sécurité : on vérifie que le membre de l'inscription est bien l'utilisateur connecté
        if ($feedback->getRegistration()->getMember() !== $this->getUser()) {
            throw $this->createAccessDeniedException("Vous n'avez pas le droit de modifier cet avis.");
        }

        $form = $this->createForm(FeedbackType::class, $feedback);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Avis mis à jour.');

            return $this->redirectToRoute('app_event_show', [
                'id' => $feedback->getRegistration()->getEvent()->getId(),
            ]);
        }

        return $this->render('feedback/create.html.twig', [
            'event' => $feedback->getRegistration()->getEvent(),
            'form' => $form->createView(),
        ]);
    }

    #[Route('/feedback/{id}/delete', name: 'app_feedback_delete', methods: ['POST'])]
    public function delete(Feedback $feedback, Request $request, EntityManagerInterface $em): Response
    {
        if ($feedback->getRegistration()->getMember() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$feedback->getId(), $request->request->get('_token'))) {
            $em->remove($feedback);
            $em->flush();
            $this->addFlash('success', 'Avis supprimé.');
        }

        return $this->redirectToRoute('app_event_show', [
            'id' => $feedback->getRegistration()->getEvent()->getId(),
        ]);
    }

    public function list(Event $event, FeedbackRepository $repo): Response
    {
        $feedbacks = $repo->findFeedbacksByEvent($event);
        $averageGrade = $repo->getAverageGradeByEvent($event);

        return $this->render('feedback/list.html.twig', [
            'event' => $event,
            'feedbacks' => $feedbacks,
            'average' => $averageGrade ? round($averageGrade, 1) : null,
        ]);
    }
}
