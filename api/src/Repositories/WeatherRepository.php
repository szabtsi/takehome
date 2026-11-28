<?php

declare(strict_types=1);

namespace ADS\TakeHome\Repositories;

use ADS\TakeHome\Framework\MySQL;
use ADS\TakeHome\Validation\DateRange;
use DateTimeImmutable;


// Időjárás adatok lekérdezéséért felelős repository osztály.
class WeatherRepository
{
    public function __construct(
        private readonly MySQL $db,
    ) {}

    /**
     * Időjárás adatok lekérése egy adott város ID-ja és egy dátumtartomány alapján.
     * 
     * @param int $cityId A város azonosítója.
     * @param DateRange $range A lekérdezendő dátumtartomány.
     *
     * @return list<array<string, scalar|null>> Rows with `date`, `maxTemp`, `minTemp` and `precipitation`.
     */
    public function findByCity(int $cityId, DateRange $range): array
    {
        return $this->db->queryAssoc(
            "SELECT
                DATE_FORMAT(STR_TO_DATE(mt.date, '%Y%m%d'), '%Y-%m-%d') AS `date`,
                mt.max_temp AS `maxTemp`,
                mnt.min_temp AS `minTemp`,
                p.precipitation AS `precipitation`
            FROM
                weather.maximum_temperatures mt
            LEFT JOIN
                weather.minimum_temperatures mnt ON mt.city_id = mnt.city_id AND mt.date = mnt.date
            LEFT JOIN
                weather.precipitation p ON mt.city_id = p.city_id AND mt.date = p.date
            WHERE
                mt.city_id = :cityId AND mt.date BETWEEN :fromDate AND :toDate
            ORDER BY
                mt.date ASC",
            [
                ":cityId" => $cityId,
                ":fromDate" => self::toStoredDate($range->from),
                ":toDate" => self::toStoredDate($range->to),
            ],
        );
    }

    private static function toStoredDate(DateTimeImmutable $date): int
    {
        return (int) $date->format("Ymd");
    }
}
