<?php

declare(strict_types=1);

namespace ADS\TakeHome\Validation;

use ADS\TakeHome\Repositories\CityRepository;
use InvalidArgumentException;

/**
 * Város ID-jára vonatkozó validációs segédosztály
 */
final class CityId
{
    private function __construct(
        public readonly int $value,
    ) {
    }

    /**
     * @param array<string, string|list<string>> $query
     *
     * @throws InvalidArgumentException
     */
    public static function fromQuery(array $query, CityRepository $cityRepository): self
    {
        $value = $query["cityId"] ?? null;
        if (!is_string($value) || !ctype_digit($value)) {
            throw new InvalidArgumentException("'cityId' pozitív egész szám kell legyen");
        }

        $cityId = (int) $value;
        if (!$cityRepository->exists($cityId)) {
            throw new InvalidArgumentException("Nem található város ezzel az azonosítóval: {$cityId}");
        }

        return new self($cityId);
    }
}
