<?php

declare(strict_types=1);

namespace ADS\TakeHome\Tests;

use ADS\TakeHome\Framework\MySQL;
use ADS\TakeHome\Repositories\CityRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CityRepositoryTest extends TestCase
{
    #[Test]
    public function findAllCastsRowsToTypedCities(): void
    {
        $db = $this->createMock(MySQL::class);
        $db->expects($this->once())
            ->method("queryAssoc")
            ->with($this->stringContains("ORDER BY region ASC, name ASC, id ASC"))
            ->willReturn([
                ["id" => "9", "name" => "Szombathely", "region" => "Dunántúl"],
                ["id" => 10, "name" => "Szombathely", "region" => "Észak és Alföld"],
            ]);

        $cities = (new CityRepository($db))->findAll();

        $this->assertSame([
            ["id" => 9, "name" => "Szombathely", "region" => "Dunántúl"],
            ["id" => 10, "name" => "Szombathely", "region" => "Észak és Alföld"],
        ], $cities);
    }

    #[Test]
    public function findAllReturnsEmptyListForEmptyTable(): void
    {
        $db = $this->createStub(MySQL::class);
        $db->method("queryAssoc")->willReturn([]);

        $this->assertSame([], (new CityRepository($db))->findAll());
    }
}
