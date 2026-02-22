<?php

namespace App\Form;

use App\Entity\Task;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Tytuł',
                'attr' => ['placeholder' => 'Co chcesz zrobić?', 'autofocus' => true],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Opis',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Dodatkowe informacje...'],
            ])
            ->add('dueDate', DateType::class, [
                'label' => 'Termin',
                'required' => false,
                'widget' => 'single_text',
            ])
            ->add('priority', ChoiceType::class, [
                'label' => 'Priorytet',
                'choices' => Task::getPriorityChoices(),
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => Task::getStatusChoices(),
            ])
            ->add('category', TextType::class, [
                'label' => 'Kategoria',
                'required' => false,
                'attr' => ['placeholder' => 'np. Praca, Uczelnia, Dom'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
        ]);
    }
}
