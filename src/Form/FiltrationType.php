<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Genre;
use App\Model\Book;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FiltrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       $builder
            ->add('search', TextType::class, [
                'label' => 'Поиск по названию книги',
                'required' => false,
                'attr' => ['placeholder' => 'Введите книгу...']
            ])
           ->add('author', TextType::class, [
               'label' => 'Поиск по автору',
               'required' => false,
               'attr' => ['placeholder' => 'Введите автора...']
           ])

           ->add('searchEverywhere', TextType::class, [
               'label' => 'Поиск по слову',
               'required' => false,
               'attr' => ['placeholder' => 'Введите слово...']
           ])


//           ->add('author', EntityType::class, [
//               'class'=>Author::class,
//               'choice_label'=>'name',
//               'query_builder' => function (EntityRepository $er) {
//                   return $er->createQueryBuilder('a')
//                       ->orderBy('TRIM(a.name)', 'ASC');
//               },
//               'placeholder' => 'Все авторы',
//               'required' => false,
//               'label' => 'Фильтр по автору'
//           ])
           ->add('genres', EntityType::class, [
               'class'=>Genre::class,
               'choice_label'=>'name',
               'placeholder' => 'Все жанры',
               'multiple' => true,
               'expanded' => true,
               'required' => false,
               'label' => 'Фильтр по жанру'
           ])
           ->add('sort', ChoiceType::class, [
                'label' => 'Сортировать по автору:',
//                'mapped' => false,
                'required' => false,
                'placeholder' => 'Выберите порядок...',
                'choices' => [
                    'От А до Я' => 'ASC',
                    'От Я до А' => 'DESC',
                ]
        ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
            'method' => 'GET',
            'csrf_protection' => false,
        ]);
    }


}