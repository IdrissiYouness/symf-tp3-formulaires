<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrderType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options,
    ): void {
        $builder
            ->add("quantity", IntegerType::class, [
                "label" => "Quantity",
                "attr" => [
                    "min" => 1,
                    "max" => 10,
                    "class" => "form-field-small",
                ],
                "data" => 1, //??
            ])
            ->add("color", ChoiceType::class, [
                "label" => "Select Color",
                "choices" => [
                    "Matte Black" => "black",
                    "Pearl White" => "white",
                    "Silver" => "silver",
                ],
                "attr" => [
                    "class" => "form-field-small",
                ],
            ])
            ->add("submit", SubmitType::class, [
                "label" => "Add to Cart",
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
