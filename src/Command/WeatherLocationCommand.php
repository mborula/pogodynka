<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Repository\LocationRepository;
use App\Service\WeatherUtil;

#[AsCommand(
    name: 'weather:location',
    description: 'Display date and temperature for location',
)]
class WeatherLocationCommand{

    public function __construct(private WeatherUtil $weatherUtil,
                                private LocationRepository $locationRepository) {}

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location ID')] int $id,

    ): int {
        $location = $this->locationRepository->find($id);
        $forecasts = $this->weatherUtil->getWeatherForLocation($location);
        $io->writeln(sprintf('Location: %s', $location->getCity()));
        $io->table(['Date', 'Temperature'], array_map(fn($m) => [
            $m->getDate()->format('Y-m-d'),
            $m->getTemperature(),
        ], $forecasts));

        return Command::SUCCESS;
    }
}
