<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Organiser;
use App\Entity\Sponsor;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('typeEvent')
            ->add('address')
            ->add('postalCode')
            ->add('city')
            ->add('dateEvent')
            ->add('startTime')
            ->add('endTime')
            ->add('maxNPeople')
            ->add('description')
            ->add('organiser', EntityType::class, [
                'class' => Organiser::class,
                'choice_label' => 'id',
            ])
            ->add('sponsors', EntityType::class, [
                'class' => Sponsor::class,
                'choice_label' => 'id',
                'multiple' => true,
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
