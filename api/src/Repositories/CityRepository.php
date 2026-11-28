<?php

declare(strict_types=1);

namespace ADS\TakeHome\Repositories;

use ADS\TakeHome\Framework\MySQL;

/**
 * Városok adatbázis lekérdező osztálya.
 */
class CityRepository
{
    public function __construct(
        private readonly MySQL $db,
    ) {}

    public function exists(int $cityId): bool
    {
        $rows = $this->db->queryAssoc(
            "SELECT 1 FROM weather.cities WHERE id = :cityId LIMIT 1",
            [":cityId" => $cityId],
        );
        return $rows !== [];
    }
}
