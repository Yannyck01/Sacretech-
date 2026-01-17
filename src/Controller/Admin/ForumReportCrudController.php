<?php

namespace App\Controller\Admin;

use App\Entity\ForumReport;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ForumReportCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ForumReport::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInPlural('Signalements')
            ->setEntityLabelInSingular('Signalement')
            ->setDateTimeFormat('dd/MM/yyyy HH:mm');
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('author', 'Signalé par')->hideOnForm();
        yield TextField::new('reason', 'Motif du signalement');

        yield TextField::new('post.content', 'Contenu du message')->onlyOnIndex();

        yield TextEditorField::new('post.content', 'Message complet')->onlyOnDetail();

        yield DateTimeField::new('createdAt', 'Date du signalement')->hideOnForm();
    }

    public function configureActions(Actions $actions): Actions
    {
        $rejectReport = Action::new('rejectReport', 'Rejeter le signalement', 'fa fa-check-circle')
            ->linkToCrudAction('rejectAction')
            ->setCssClass('btn btn-outline-success');

        $deletePost = Action::new('deletePost', 'Supprimer le message', 'fa fa-trash')
            ->linkToCrudAction('deletePostAction')
            ->setCssClass('btn btn-danger');

        return $actions
            ->add(Crud::PAGE_DETAIL, $rejectReport)
            ->add(Crud::PAGE_DETAIL, $deletePost)
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->remove(Crud::PAGE_DETAIL, Action::DELETE)
            ->disable(Action::EDIT, Action::NEW);
    }

    /**
     * Action personnalisée pour rejeter un signalement.
     * Cette méthode supprime l'entité ForumReport (la plainte) mais conserve l'entité ForumPost (le message).
     */
    public function rejectAction(AdminContext $context, EntityManagerInterface $em)
    {
        // Récupération de l'ID du signalement depuis l'URL de la requête GET
        $reportId = $context->getRequest()->query->get('entityId');
        $report = $em->getRepository(ForumReport::class)->find($reportId);

        if ($report) {
            // On supprime uniquement l'objet signalement
            $em->remove($report);
            $em->flush();

            // Notification visuelle pour confirmer que le message n'a pas été touché
            $this->addFlash('success', 'Le signalement a été rejeté (le message est conservé).');
        }

        // Redirection automatique vers la liste des signalements après l'action
        return $this->redirectToRoute('admin_forum_report_index');
    }

    /**
     * Action personnalisée pour supprimer définitivement le message signalé.
     * En supprimant le Post, le signalement associé sera aussi supprimé via la base de données (onDelete="CASCADE").
     */
    public function deletePostAction(AdminContext $context, EntityManagerInterface $em)
    {
        // Récupération de l'ID du signalement pour identifier le message lié
        $reportId = $context->getRequest()->query->get('entityId');
        $report = $em->getRepository(ForumReport::class)->find($reportId);

        $post = $report?->getPost();

        if ($post) {
            $em->remove($post);
            $em->flush();
            $this->addFlash('success', 'Le message et le signalement ont été supprimés définitivement.');
        } else {
            $this->addFlash('warning', 'Action impossible : le message n\'existe plus.');
        }

        return $this->redirectToRoute('admin_forum_report_index');
    }
}
