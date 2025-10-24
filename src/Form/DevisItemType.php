<?php
// src/Form/DevisItemType.php
namespace App\Form;

use App\Entity\DevisItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DevisItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('description', TextType::class, ['label' => 'Désignation'])
            ->add('quantite', NumberType::class, ['label' => 'Quantité'])
            ->add('prixUnitaire', NumberType::class, ['label' => 'Prix unitaire (€)'])
            ->add('tva', ChoiceType::class, [
                'label' => 'TVA',
                'required' => false,
                'placeholder' => 'TVA',
                'choices' => [
                    '0%' => 0,
                    '10%' => 10,
                    '15%' => 15,
                    '20%' => 20,
                    '30%' => 30,
                ],
                'attr' => ['class' => 'form-select']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DevisItem::class,
        ]);
    }
}


