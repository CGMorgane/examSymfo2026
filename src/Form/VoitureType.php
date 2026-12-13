<?php

namespace App\Form;

use App\Entity\Voiture;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\All;

class VoitureType extends AbstractType
{
    /**
     * Construit les champs du formulaire d'ajout d'une voiture
     *
     * @param FormBuilderInterface $builder
     * @param array $options
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, ['label' => 'Marque'])
            ->add('modele', TextType::class, ['label' => 'Modèle'])
            ->add('imageCouverture', FileType::class, [
                'label' => 'Image de couverture (JPG, PNG ou WEBP)',
                'mapped' => false,
                'constraints' => [
                    new NotNull(message: 'Ajoutez une image de couverture.'),
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Le fichier doit être une image JPG, PNG ou WEBP.',
                    ),
                ],
            ])
            ->add('galerie', FileType::class, [
                'label' => 'Images de la galerie (plusieurs possibles)',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'constraints' => [
                    new All(
                        constraints: [
                            new File(
                                maxSize: '5M',
                                mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                                mimeTypesMessage: 'Chaque image doit être un fichier JPG, PNG ou WEBP.',
                            ),
                        ],
                    ),
                ],
            ])
            ->add('km', IntegerType::class, ['label' => 'Kilométrage'])
            ->add('prix', IntegerType::class, ['label' => 'Prix (€)'])
            ->add('nbProprietaires', IntegerType::class, ['label' => 'Nombre de propriétaires'])
            ->add('cylindree', IntegerType::class, ['label' => 'Cylindrée (cm³)'])
            ->add('puissance', IntegerType::class, ['label' => 'Puissance (ch)'])
            ->add('carburant', ChoiceType::class, [
                'label' => 'Carburant',
                'choices' => [
                    'Essence' => 'Essence',
                    'Diesel' => 'Diesel',
                    'Hybride' => 'Hybride',
                    'Électrique' => 'Électrique',
                ],
            ])
            ->add('anneeMiseEnCirculation', IntegerType::class, ['label' => 'Année de mise en circulation'])
            ->add('transmission', ChoiceType::class, [
                'label' => 'Transmission',
                'choices' => [
                    'Manuelle' => 'Manuelle',
                    'Automatique' => 'Automatique',
                ],
            ])
            ->add('description', TextareaType::class, ['label' => 'Description'])
            ->add('options', TextareaType::class, [
                'label' => 'Options',
                'required' => false,
            ])
        ;
    }

    /**
     * Lie le formulaire à l'entité Voiture
     *
     * @param OptionsResolver $resolver
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}