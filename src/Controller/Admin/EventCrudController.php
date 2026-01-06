<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use App\Enum\TypeEvent;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TimeField;

class EventCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Event::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Événement')
            ->setEntityLabelInPlural('Événements')
        ;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_NEW, Action::INDEX)
            ->add(Crud::PAGE_EDIT, Action::INDEX)
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Nom');
        yield ChoiceField::new('typeEvent', 'Type')
            ->setChoices(TypeEvent::cases());
        yield TextField::new('address', 'Adresse');
        yield TextField::new('postalCode', 'Code Postal');
        yield TextField::new('city', 'Ville');
        yield DateField::new('dateEvent', 'Date');
        yield TimeField::new('startTime', 'Heure de début');
        yield TimeField::new('endTime', 'Heure de fin');
        yield IntegerField::new('maxNPeople', 'Nb Max Personnes');
        yield TextEditorField::new('description');
        yield AssociationField::new('organiser', 'Organisateur')
            ->setFormTypeOption('choice_label', 'lastName');
        yield AssociationField::new('sponsors', 'Sponsors')
            ->setFormTypeOption('choice_label', 'name');
    }
}
