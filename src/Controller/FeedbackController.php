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

        // --- RECHERCHE DE L'AVIS EXISTANT POUR ÉVITER LES DOUBLONS ---
        $feedback = $feedbackRepo->findOneBy(['registration' => $registration]);

        if ($feedback) {
            if ($request->isMethod('GET')) {
                $this->addFlash('info', 'Vous modifiez votre avis existant.');
                $request->getSession()->save();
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

            $this->addFlash('success', 'Votre avis a été mis à jour !');
            $request->getSession()->save();

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        return $this->render('feedback/create.html.twig', [
            'event' => $event,
            'form' => $form->createView(),
            'feedback' => $feedback,
        ]);
    }

    #[Route('/feedback/{id}/delete', name: 'app_feedback_delete', methods: ['POST'])]
    public function delete(Feedback $feedback, Request $request, EntityManagerInterface $em): Response
    {
        if ($feedback->getRegistration()->getMember() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$feedback->getId(), $request->request->get('_token'))) {
            $eventId = $feedback->getRegistration()->getEvent()->getId();

            $em->remove($feedback);
            $em->flush();

            $this->addFlash('success', 'Avis supprimé.');
            $request->getSession()->save();

            return $this->redirectToRoute('app_event_show', ['id' => $eventId]);
        }

        return $this->redirectToRoute('app_event_show', [
            'id' => $feedback->getRegistration()->getEvent()->getId()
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
