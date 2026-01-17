<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Member;
use App\Entity\Sponsor;
use App\Enum\TypeEvent;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom',
                'empty_data' => '',
            ])
            ->add('typeEvent', EnumType::class, [
                'class' => TypeEvent::class,
                'choice_label' => 'name',
                'label' => 'Type',
                'empty_data' => '',
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse',
                'empty_data' => '',
            ])
            ->add('postalCode', TextType::class, [
                'label' => 'Code postal',
                'empty_data' => '',
            ])
            ->add('city', TextType::class, [
                'label' => 'Ville',
                'empty_data' => '',
            ])
            ->add('dateEvent', DateType::class, [
                'label' => 'Date',
            ])
            ->add('startTime', TimeType::class, [
                'label' => 'Heure de début',
            ])
            ->add('endTime', TimeType::class, [
                'label' => 'Heure de fin',
                'required' => false,
            ])
            ->add('maxNPeople', IntegerType::class, [
                'label' => 'Nombre de personnes maximum',
            ])
            ->add('description', TextType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('organiser', EntityType::class, [
                'class' => Member::class,
                'mapped' => false,
                'label' => 'Organisateur',
                'placeholder' => 'Choisir un organisateur',
                'choice_label' => function (Member $member) {
                    return $member->getFirstName().' '.$member->getLastName();
                },
                'required' => false,
                'query_builder' => function (EntityRepository $entityRepository) {
                    return $entityRepository->createQueryBuilder('c')
                        ->where('c.roles LIKE :role')
                        ->setParameter('role', '%"ROLE_ORGANISER"%')
                        ->orderBy('c.lastName', 'ASC');
                },
            ])
            ->add('sponsors', EntityType::class, [
                'class' => Sponsor::class,
                'choice_label' => 'name',
                'label' => 'Sponsor(s)',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'query_builder' => function (EntityRepository $entityRepository) {
                    return $entityRepository->createQueryBuilder('c')
                        ->orderBy('c.name', 'ASC');
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}
