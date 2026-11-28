<?php

declare(strict_types=1);

namespace ADS\TakeHome\Validation;

use ADS\TakeHome\Repositories\CityRepository;
use InvalidArgumentException;

/**
 * Régiómegnevezésre vonatkozó validációs segédosztály.
 */
final class Region
{
    private function __construct(
        public readonly string $value,
    ) {
    }

    /**
     * @param array<string, string|list<string>> $query
     *
     * @throws InvalidArgumentException ha a `region` paraméter hiányzik, üres, vagy egyetlen város sem tartozik a régióhoz.
     */
    public static function fromQuery(array $query, CityRepository $cityRepository): self
    {
        $value = $query["region"] ?? null;
        if (!is_string($value) || trim($value) === "") {
            throw new InvalidArgumentException("'region' query paraméter kötelező");
        }

        $region = trim($value);
        if (!$cityRepository->regionExists($region)) {
            throw new InvalidArgumentException("Nem található régió ezzel a névvel: {$region}");
        }

        return new self($region);
    }
}
