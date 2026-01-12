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

    // Utilisé par le render(controller(...)) dans show.html.twig
    public function list(Event $event, FeedbackRepository $repo): Response
    {
        $feedbacks = $repo->findFeedbacksByEvent($event);

        return $this->render('feedback/list.html.twig', [
            'feedbacks' => $feedbacks,
        ]);
    }
}
