<?php

namespace App\Form;

use App\Entity\Feedback;
use Symfony\Component\Form\AbstractType;

use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FeedbackForm extends AbstractType
{

//    Метод который собирает нашу форму  из  определенных полей  - buildForm встроенна
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
//        собирает форму по частям
//        $builder являеться строителем который строит нашу форму
//        указываем поля которые нам нужно создать

        $builder
            ->add('name')
            ->add('email')
            ->add('message', TextareaType::class);
    }

//    Все данные будут связанны с клаассом Feedback
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Feedback::class,
        ]);
    }
}