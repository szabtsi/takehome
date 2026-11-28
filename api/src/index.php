<?php

namespace ADS\TakeHome;

include __DIR__ . "/../vendor/autoload.php";

use ADS\TakeHome\Controllers\CityController;
use ADS\TakeHome\Controllers\ExampleController;
use ADS\TakeHome\Controllers\WeatherController;
use ADS\TakeHome\Framework\MySQL;
use ADS\TakeHome\Framework\Router;
use ADS\TakeHome\Repositories\CityRepository;
use ADS\TakeHome\Repositories\WeatherRepository;

$router = new Router();

$mysql = new MySQL("db", "weather", "root", "root");
$helloController = new ExampleController(greeting: "Hello", db: $mysql);
$cityRepository = new CityRepository(db: $mysql);
$weatherRepository = new WeatherRepository(db: $mysql);
$cityController = new CityController(cityRepository: $cityRepository);
$weatherController = new WeatherController(cityRepository: $cityRepository, weatherRepository: $weatherRepository);

$router->addRoute("GET", "/hello", $helloController->sayHello(...));
$router->addRoute("GET", "/budapest", $helloController->getBudapestMaxTempCount(...));
$router->addRoute("GET", "/cities", $cityController->getCities(...));
$router->addRoute("GET", "/weather/city", $weatherController->getCityWeather(...));
$router->addRoute("GET", "/weather/region", $weatherController->getRegionWeather(...));

$router->handleRequest();
