<?php

declare(strict_types=1);

namespace ADS\TakeHome\Controllers;

use ADS\TakeHome\Framework\HttpRequest;
use ADS\TakeHome\Framework\HttpResponseInterface;
use ADS\TakeHome\Framework\JsonHttpResponse;
use ADS\TakeHome\Repositories\CityRepository;
use ADS\TakeHome\Repositories\WeatherRepository;
use ADS\TakeHome\Validation\CityId;
use ADS\TakeHome\Validation\DateRange;
use InvalidArgumentException;

class WeatherController
{
    public function __construct(
        private readonly CityRepository $cityRepository,
        private readonly WeatherRepository $weatherRepository,
    ) {}

    /**
     * GET /weather/city?cityId=1&fromDate=2023-01-01&toDate=2023-01-31
     * 
     * Időjárás adatok lekérése egy adott város ID-ja és egy dátumtartomány alapján.
     *
     */
    public function getCityWeather(HttpRequest $request): HttpResponseInterface
    {
        try {
            $cityId = CityId::fromQuery($request->query, $this->cityRepository);
            $range = DateRange::fromQuery($request->query);
        } catch (InvalidArgumentException $e) {
            return new JsonHttpResponse(["error" => $e->getMessage()], 400);
        }

        return new JsonHttpResponse($this->weatherRepository->findByCity($cityId->value, $range));
    }
}
