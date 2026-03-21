<?php

namespace App\Controller;


use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

final class CityEditionController extends AbstractController
{
    #[Route('/city/edition', name: 'app_city_edition')]
    public function creatCityEdition(EntityManagerInterface $em)
    {

    }

}
