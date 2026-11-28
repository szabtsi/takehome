<?php

declare(strict_types=1);

namespace ADS\TakeHome\Tests;

use ADS\TakeHome\Controllers\WeatherController;
use ADS\TakeHome\Framework\HttpRequest;
use ADS\TakeHome\Repositories\CityRepository;
use ADS\TakeHome\Repositories\WeatherRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class WeatherControllerTest extends TestCase
{
    private const VALID_QUERY = ["cityId" => "1", "fromDate" => "2023-01-01", "toDate" => "2023-01-03"];
    private const VALID_REGION_QUERY = ["region" => "Dunántúl", "fromDate" => "2023-01-01", "toDate" => "2023-01-03"];

    #[Test]
    public function returnsWeatherDataForValidQuery(): void
    {
        $rows = [["date" => "2023-01-01", "maxTemp" => 8.5, "minTemp" => 3.4, "precipitation" => 0.0]];

        $weatherRepository = $this->createMock(WeatherRepository::class);
        $weatherRepository->expects($this->once())
            ->method("findByCity")
            ->with(1, $this->anything())
            ->willReturn($rows);

        $response = $this->controller(cityExists: true, weatherRepository: $weatherRepository)
            ->getCityWeather(new HttpRequest(self::VALID_QUERY));

        $this->assertSame(200, $response->getStatus());
        $this->assertSame(json_encode($rows), $response->getBody());
    }

    /**
     * @return iterable<string, array{array<string, string|list<string>>, bool}>
     */
    public static function invalidRequests(): iterable
    {
        yield "missing cityId" => [array_diff_key(self::VALID_QUERY, ["cityId" => true]), true];
        yield "non-numeric cityId" => [["cityId" => "abc"] + self::VALID_QUERY, true];
        yield "unknown cityId" => [["cityId" => "999"] + self::VALID_QUERY, false];
        yield "invalid date format" => [["fromDate" => "20230101"] + self::VALID_QUERY, true];
        yield "fromDate after toDate" => [["fromDate" => "2023-02-01"] + self::VALID_QUERY, true];
    }

    /**
     * @param array<string, string|list<string>> $query
     */
    #[Test]
    #[DataProvider("invalidRequests")]
    public function returnsBadRequestForInvalidQuery(array $query, bool $cityExists): void
    {
        $weatherRepository = $this->createMock(WeatherRepository::class);
        $weatherRepository->expects($this->never())->method("findByCity");

        $response = $this->controller(cityExists: $cityExists, weatherRepository: $weatherRepository)
            ->getCityWeather(new HttpRequest($query));

        $this->assertSame(400, $response->getStatus());
        $this->assertStringContainsString('"error"', (string) $response->getBody());
    }

    #[Test]
    public function returnsRegionWeatherDataForValidQuery(): void
    {
        $rows = [["date" => "2023-01-01", "maxTemp" => 13.62, "minTemp" => 3.68, "precipitation" => 0.03]];

        $weatherRepository = $this->createMock(WeatherRepository::class);
        $weatherRepository->expects($this->once())
            ->method("findByRegion")
            ->with("Dunántúl", $this->anything())
            ->willReturn($rows);

        $response = $this->controller(regionExists: true, weatherRepository: $weatherRepository)
            ->getRegionWeather(new HttpRequest(self::VALID_REGION_QUERY));

        $this->assertSame(200, $response->getStatus());
        $this->assertSame(json_encode($rows), $response->getBody());
    }

    /**
     * @return iterable<string, array{array<string, string|list<string>>, bool}>
     */
    public static function invalidRegionRequests(): iterable
    {
        yield "missing region" => [array_diff_key(self::VALID_REGION_QUERY, ["region" => true]), true];
        yield "empty region" => [["region" => "  "] + self::VALID_REGION_QUERY, true];
        yield "array region" => [["region" => ["Dunántúl"]] + self::VALID_REGION_QUERY, true];
        yield "unknown region" => [["region" => "Atlantisz"] + self::VALID_REGION_QUERY, false];
        yield "invalid date format" => [["fromDate" => "20230101"] + self::VALID_REGION_QUERY, true];
        yield "fromDate after toDate" => [["fromDate" => "2023-02-01"] + self::VALID_REGION_QUERY, true];
    }

    /**
     * @param array<string, string|list<string>> $query
     */
    #[Test]
    #[DataProvider("invalidRegionRequests")]
    public function returnsBadRequestForInvalidRegionQuery(array $query, bool $regionExists): void
    {
        $weatherRepository = $this->createMock(WeatherRepository::class);
        $weatherRepository->expects($this->never())->method("findByRegion");

        $response = $this->controller(regionExists: $regionExists, weatherRepository: $weatherRepository)
            ->getRegionWeather(new HttpRequest($query));

        $this->assertSame(400, $response->getStatus());
        $this->assertStringContainsString('"error"', (string) $response->getBody());
    }

    private function controller(
        WeatherRepository $weatherRepository,
        bool $cityExists = false,
        bool $regionExists = false,
    ): WeatherController {
        $cityRepository = $this->createStub(CityRepository::class);
        $cityRepository->method("exists")->willReturn($cityExists);
        $cityRepository->method("regionExists")->willReturn($regionExists);

        return new WeatherController($cityRepository, $weatherRepository);
    }
}
