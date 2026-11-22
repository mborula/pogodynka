<?php

namespace App\Command;

use App\Repository\LocationRepository;
use App\Service\WeatherUtil;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'location:codecity',
    description: 'Get location by country code and city name',
)]
class LocationCodecityCommand{
    public function __construct(private LocationRepository $locationRepository) {}


    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Code of the country')] string $country,
        #[Argument('Name of the city')] string $city,
    ): int {
        $location = $this->locationRepository->findByCountryAndCity($country, $city);
        $io->writeln(sprintf('Country: %s, City: %s', $country, $city));

        $io->table(['Latitude', 'Longitude '],
            array_map(fn($m) => [
            $m->getLatitude(),
            $m->getLongtitude(),
        ],$location));
        return Command::SUCCESS;
    }
}
