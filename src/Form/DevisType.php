<?php
// src/Form/DevisType.php
namespace App\Form;

use App\Entity\Devis;
use App\Entity\Client;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DevisType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => 'nom',
                'label' => 'Client existant',
                'required' => false,
                'placeholder' => 'Sélectionner un client existant',
            ]);

            if (!$options['edit_mode']) {
                $builder->add('newClient', ClientType::class, [
                    'mapped' => false,
                    'required' => false,
                ]);
            }

        $builder->add('items', CollectionType::class, [
                'entry_type' => DevisItemType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'label' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Devis::class,
            'edit_mode' => false,
        ]);
    }
}



