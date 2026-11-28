<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        WeatherUtil $util,
        #[MapQueryParameter] string $city,
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $format,
        #[MapQueryParameter] bool $twig = false,
    ): Response
    {
        $forecasts = $util->getWeatherForCountryAndCity($country,$city);
        if ($format === 'json'){
            return $this->json([
                'forecasts' => array_map(fn(Forecast $m) => [
                    'date' => $m->getDate()->format('Y-m-d'),
                    'celsius' => $m->getTemperature(),
                    'fahrenheit' => $m->getFahrenheit(),
                ], $forecasts),
            ]);
        }
        if ($format === 'csv') {
            $lines = ['city,country,date,celsius,fahrenheit'];

            foreach ($forecasts as $forecast) {
                $lines[] = implode(',', [
                    $city,
                    $country,
                    $forecast->getDate()->format('Y-m-d'),
                    $forecast->getTemperature(),
                    $forecast->getFahrenheit(),
                ]);
            }

            return new Response(implode("\n", $lines), 200);
        }

        return new Response('Invalid format', 400);
    }
}
