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
        $registration = $regRepo->findOneBy([
            'event' => $event,
            'member' => $this->getUser(),
        ]);

        if (!$registration) {
            $this->addFlash('danger', 'Vous devez être inscrit pour laisser un avis.');

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        $feedback = $feedbackRepo->findOneBy(['registration' => $registration]);

        if (!$feedback) {
            $feedback = new Feedback();
            $feedback->setRegistration($registration);
            $flashMessage = 'Votre avis a été enregistré.';
        } else {
            $flashMessage = 'Votre avis a été mis à jour.';
        }

        $form = $this->createForm(FeedbackType::class, $feedback);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $feedback->setDate(new \DateTime());
            $em->persist($feedback);
            $em->flush();

            $this->addFlash('success', $flashMessage);

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        return $this->render('feedback/create.html.twig', [
            'event' => $event,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/event/{id}/feedbacks/list', name: 'app_feedback_list')]
    public function list(Event $event, FeedbackRepository $repo): Response
    {
        $feedbacks = $repo->createQueryBuilder('f')
            ->join('f.registration', 'r')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->getQuery()
            ->getResult();

        return $this->render('feedback/list.html.twig', [
            'feedbacks' => $feedbacks,
        ]);
    }

    #[Route('/feedback/{id}/delete', name: 'app_delete_feedback', methods: ['POST'])]
    public function delete(Feedback $feedback, Request $request, EntityManagerInterface $em): Response
    {
        if ($feedback->getRegistration()->getMember() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$feedback->getId(), $request->request->get('_token'))) {
            $eventId = $feedback->getRegistration()->getEvent()->getId();
            $em->remove($feedback);
            $em->flush();

            $this->addFlash('success', 'Votre avis a été supprimé.');

            return $this->redirectToRoute('app_event_show', ['id' => $eventId]);
        }

        return $this->redirectToRoute('app_home');
    }
}
