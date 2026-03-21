<?php

namespace App\Command;

use App\Entity\City;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:add-city', description: 'Add a short description for your command',)]
class AddCityCommand extends Command
{
    public function __construct(
        protected EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('name', InputArgument::REQUIRED, 'Название города');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $cityName = $input->getArgument('name');

        if ($cityName) {
            $city = new City();
            $city->setName($cityName);

            $this->em->persist($city);
            $this->em->flush();
            $io->success(sprintf('Город "%s" успешно добавлен!', $cityName));
            return Command::SUCCESS;
        }else{
            $io->error('Ошибка при сохранении');
            return Command::FAILURE;
        }


    }
}
