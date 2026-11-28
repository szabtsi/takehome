<?php

declare(strict_types=1);

namespace ADS\TakeHome\Tests;

use ADS\TakeHome\Controllers\CityController;
use ADS\TakeHome\Framework\HttpRequest;
use ADS\TakeHome\Repositories\CityRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CityControllerTest extends TestCase
{
    #[Test]
    public function returnsAllCitiesAsJson(): void
    {
        $cities = [
            ["id" => 3, "name" => "Keszthely", "region" => "Dunántúl"],
            ["id" => 9, "name" => "Szombathely", "region" => "Dunántúl"],
            ["id" => 10, "name" => "Szombathely", "region" => "Észak és Alföld"],
        ];

        $cityRepository = $this->createMock(CityRepository::class);
        $cityRepository->expects($this->once())->method("findAll")->willReturn($cities);

        $response = (new CityController($cityRepository))->getCities(new HttpRequest([]));

        $this->assertSame(200, $response->getStatus());
        $this->assertSame($cities, json_decode((string) $response->getBody(), true));
    }

    #[Test]
    public function keepsAccentedCharactersUnescaped(): void
    {
        $cityRepository = $this->createStub(CityRepository::class);
        $cityRepository->method("findAll")->willReturn([["id" => 5, "name" => "Nyíregyháza", "region" => "Észak és Alföld"]]);

        $response = (new CityController($cityRepository))->getCities(new HttpRequest([]));

        $this->assertStringContainsString("Nyíregyháza", (string) $response->getBody());
    }

    #[Test]
    public function returnsEmptyListWhenThereAreNoCities(): void
    {
        $cityRepository = $this->createStub(CityRepository::class);
        $cityRepository->method("findAll")->willReturn([]);

        $response = (new CityController($cityRepository))->getCities(new HttpRequest([]));

        $this->assertSame(200, $response->getStatus());
        $this->assertSame("[]", $response->getBody());
    }

    #[Test]
    public function ignoresQueryParameters(): void
    {
        $cityRepository = $this->createMock(CityRepository::class);
        $cityRepository->expects($this->once())->method("findAll")->willReturn([]);

        $response = (new CityController($cityRepository))->getCities(new HttpRequest(["region" => ["x"]]));

        $this->assertSame(200, $response->getStatus());
    }
}
