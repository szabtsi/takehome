<?php

declare(strict_types=1);

namespace ADS\TakeHome\Validation;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Validációs segédosztály, ami a dátumtartományokat ellenőrzi.
 */
final class DateRange
{
    private function __construct(
        public readonly DateTimeImmutable $from,
        public readonly DateTimeImmutable $to,
    ) {
    }

    /**
     * @param array<string, string|list<string>> $query
     *
     * @throws InvalidArgumentException ha egy dátum paraméter hiányzik vagy érvénytelen, vagy ha a `fromDate` későbbi, mint a `toDate`.
     */
    public static function fromQuery(array $query): self
    {
        $from = self::parseDate($query, "fromDate");
        $to = self::parseDate($query, "toDate");
        if ($from > $to) {
            throw new InvalidArgumentException("'fromDate' paraméternek korábban kell lennie, mint 'toDate'");
        }
        return new self($from, $to);
    }

    /**
     * @param array<string, string|list<string>> $query
     *
     * @throws InvalidArgumentException
     */
    private static function parseDate(array $query, string $name): DateTimeImmutable
    {
        $value = $query[$name] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException("'{$name}' query paraméter kötelező");
        }

        $date = DateTimeImmutable::createFromFormat("!Y-m-d", $value);
        if ($date === false || $date->format("Y-m-d") !== $value) {
            throw new InvalidArgumentException("'{$name}' YYYY-MM-DD formátumban kell megadni");
        }
        return $date;
    }
}
