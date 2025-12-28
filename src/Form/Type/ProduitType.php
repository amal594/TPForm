<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('quantity', IntegerType::class, [
                'label' => false, // نخليو label فـ HTML مباشرة
                'attr' => [
                    'min' => 1,
                    'max' => 10,
                    'value' => 1,
                    'class' => 'form-control',
                    'style' => 'max-width:100px;'
                ]
            ])
            ->add('color', ChoiceType::class, [
                'label' => false,
                'choices' => [
                    'Matte Black' => 'black',
                    'Pearl White' => 'white',
                    'Silver' => 'silver'
                ],
                'attr' => [
                    'class' => 'form-select',
                    'style' => 'max-width:200px;'
                ]
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Add to Cart',
                'attr' => ['class' => 'btn btn-primary btn-lg']
            ]);
    }
}
