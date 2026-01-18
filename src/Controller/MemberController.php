<?php

namespace App\Controller;

use App\Entity\Member;
use App\Form\MemberType;
use App\Repository\MemberRepository;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class MemberController extends AbstractController
{
    // Liste des membres
    #[Route('/member', name: 'app_member_index')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(MemberRepository $memberRepository): Response
    {
        return $this->render('member/index.html.twig', [
            'members' => $memberRepository->findAll(),
        ]);
    }

    // Création d'un nouveau membre
    #[Route('/member/new', name: 'app_member_new')]
    public function new(Member $member, Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        $member = new Member();
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $member->setPassword($userPasswordHasher->hashPassword($member, $plainPassword));
            }

            $profilePictureFile = $form->get('profilePictureFile')->getData();

            if ($profilePictureFile) {
                $fileContent = file_get_contents($profilePictureFile->getPathname());
                $member->setProfilePicture($fileContent);
            }

            $entityManager->persist($member);
            $entityManager->flush();

            return $this->redirectToRoute('app_member_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('member/new.html.twig', [
            'member' => $member,
            'form' => $form,
        ]);
    }

    // Détails d'un membre
    #[Route('/member/{id}', name: 'app_member_show')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function show(Member $member, RegistrationRepository $registrationRepository): Response
    {
        // Si tu n'es pas ADMIN et que tu essaies de voir un autre profil que le tien
        if (!$this->isGranted('ROLE_ADMIN') && $this->getUser()->getUserIdentifier() !== $member->getUserIdentifier()) {
            throw $this->createAccessDeniedException('Vous ne pouvez voir que votre propre profil.');
        }

        $upcomingRegistrations = $registrationRepository->findUpcomingByMember($member);
        $pastRegistrations = $registrationRepository->findPastByMemberAndYear($member, (int) date('Y'));

        return $this->render('member/show.html.twig', [
            'member' => $member,
            'upcomingRegistrations' => $upcomingRegistrations,
            'pastRegistrations' => $pastRegistrations,
        ]);
    }

    // Édition d'un membre existant
    #[Route('/member/{id}/edit', name: 'app_member_edit', requirements: ['id' => Requirement::DIGITS])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function edit(Request $request, Member $member, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        if ($this->getUser()->getId() !== $member->getId()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(MemberType::class, $member);
        $form->remove('plainPassword');
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $profilePictureFile = $form->get('profilePictureFile')->getData();

            if ($profilePictureFile) {
                $fileContent = file_get_contents($profilePictureFile->getPathname());
                $member->setProfilePicture($fileContent);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_member_show', ['id' => $member->getId()]);
        }

        return $this->render('member/edit.html.twig', [
            'member' => $member,
            'form' => $form,
        ]);
    }

    #[Route('/member/{id}/change-password', name: 'app_member_change_password', requirements: ['id' => Requirement::DIGITS], methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function changePassword(Request $request, Member $member, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser()->getId() !== $member->getId()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(\App\Form\ChangePasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = $form->get('newPassword')->getData();

            $member->setPassword(
                $userPasswordHasher->hashPassword($member, $newPassword)
            );

            $entityManager->flush();

            $this->addFlash('success', 'Mot de passe modifié avec succès.');

            return $this->redirectToRoute('app_member_show', ['id' => $member->getId()]);
        }

        return $this->render('member/change_password.html.twig', [
            'member' => $member,
            'form' => $form,
        ]);
    }

    #[Route('/member/{id}/delete', name: 'app_member_delete', requirements: ['id' => Requirement::DIGITS], methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function delete(Member $member, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser()->getId() !== $member->getId()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class, ['label' => 'Supprimer'])
            ->add('cancel', SubmitType::class, ['label' => 'Annuler'])
            ->getForm();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $deleteButton = $form->get('delete');

            if ($form->getClickedButton() === $deleteButton) {
                $entityManager->remove($member);
                $entityManager->flush();

                return $this->redirectToRoute('app_member_index');
            }

            return $this->redirectToRoute('app_member_show', [
                'id' => $member->getId(),
            ]);
        }

        return $this->render('member/delete.html.twig', [
            'form' => $form,
            'member' => $member,
        ]);
    }
}
