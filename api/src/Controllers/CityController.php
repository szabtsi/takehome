<?php

declare(strict_types=1);

namespace ADS\TakeHome\Controllers;

use ADS\TakeHome\Framework\HttpRequest;
use ADS\TakeHome\Framework\HttpResponseInterface;
use ADS\TakeHome\Framework\JsonHttpResponse;
use ADS\TakeHome\Repositories\CityRepository;

class CityController
{
    public function __construct(
        private readonly CityRepository $cityRepository,
    ) {
    }

    /**
     * GET /cities
     *
     * Az összes város azonosítóval, névvel és régióval.
     */
    public function getCities(HttpRequest $request): HttpResponseInterface
    {
        return new JsonHttpResponse($this->cityRepository->findAll());
    }
}
