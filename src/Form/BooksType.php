<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\City;
use App\Entity\Genre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Vich\UploaderBundle\Form\Type\VichImageType;


class BooksType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('title')

            ->add('imageFile', VichImageType::class, [
                'attr' => ['accept' =>  'image/png',
                                        'image/jpeg',
                                        'image/png',],
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
                'asset_helper' => true,
                'image_uri' => false,
            ])

            ->add('author', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'name',
                'required' => true,
                'placeholder' => ''
            ])
            ->add('genre', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'required' => true,
                'multiple' => true,
                'expanded' => true,
            ])

            ->add('city', EntityType::class, [
                'class' => City::class,
                'choice_label' => 'name',
                'required' => true,
            ])

            ->add('publication', DateType::class, [
            'widget' => 'single_text',
                'constraints' => [
                    new LessThanOrEqual([
                        'value' => 'today',
                        'message' => 'Дата не может быть позже сегодня',
                    ]),
                ],
                ]);
    }

//    public function configureOptions(OptionsResolver $resolver)
//    {
//       $resolver->setDefaults([
//           'data_class' => Books::class,
//       ]);
//    }

}