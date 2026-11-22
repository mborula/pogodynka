<?php

namespace App\Controller;

use App\Entity\Location;
use App\Repository\ForecastRepository;
use App\Service\WeatherUtil;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/weather/{country}/{city}', name: 'app_weather')]
    public function city(#[MapEntity(expr: 'repository.findOneBy({"country": country, "city": city})')]
        Location $location,
        WeatherUtil $util,
    ): Response {
        $forecasts = $util->getWeatherForLocation($location);

        return $this->render('weather/index.html.twig', [
            'location' => $location,
            'forecasts' => $forecasts,
        ]);
    }
}


//php -S localhost:57939 -t .\public\

