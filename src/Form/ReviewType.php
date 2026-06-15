<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A validációs szabályok a Review entitáson, egyetlen helyen vannak definiálva (DRY).
 */
class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('companyName', TextType::class, [
                'label' => 'Cégnév',
                'attr' => ['placeholder' => 'pl. Trustindex Kft.'],
            ])
            ->add('rating', IntegerType::class, [
                'label' => 'Értékelés (1–5)',
                'attr' => ['min' => 1, 'max' => 5],
            ])
            ->add('reviewText', TextareaType::class, [
                'label' => 'Vélemény',
                'attr' => ['rows' => 5, 'placeholder' => 'Írd le a tapasztalatod...'],
            ])
            ->add('authorEmail', EmailType::class, [
                'label' => 'E-mail cím',
                'attr' => ['placeholder' => 'pl. nev@example.com'],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Vélemény beküldése',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
