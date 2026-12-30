<?php
namespace App;

/**
 * Pure functions: no network, no clock ("today" is a parameter) – easy to test.
 */
class Holidays
{
    /** The countries the page offers. */
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'ME' => 'Montenegro',
        'SI' => 'Slovenia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    public const MIN_YEAR = 2020;
    public const MAX_YEAR = 2035;

    /** "2027" -> 2027; null when it is not a year the page supports. */
    public static function parseYear(string $value): ?int
    {
        $year = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => self::MIN_YEAR, 'max_range' => self::MAX_YEAR],
        ]);
        return $year === false ? null : $year;
    }

    /** The raw Nager.Date answer -> only what the page needs. $today is Y-m-d. */
    public static function summarize(string $country, int $year, array $raw, string $today): array
    {
        if (!array_is_list($raw)) {
            throw new \InvalidArgumentException('The API answer is not a list of holidays.');
        }

        $holidays = [];
        foreach ($raw as $item) {
            if (!isset($item['date'], $item['name'])) {
                continue;                               // an incomplete entry is of no use to the page
            }
            $day = new \DateTimeImmutable($item['date']);
            $holidays[] = [
                'date'      => $item['date'],
                'weekday'   => $day->format('l'),
                'name'      => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
                'weekend'   => (int) $day->format('N') >= 6,
                'regional'  => !($item['global'] ?? true),
            ];
        }
        usort($holidays, fn (array $a, array $b): int => $a['date'] <=> $b['date']);

        return [
            'country'  => $country,
            'year'     => $year,
            'count'    => count($holidays),
            'next'     => self::next($holidays, $today),
            'holidays' => $holidays,
        ];
    }

    /** The first holiday that is today or later, or null when none is left. Expects a sorted list. */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $holiday) {
            if ($holiday['date'] >= $today) {
                $days = (new \DateTimeImmutable($today))->diff(new \DateTimeImmutable($holiday['date']))->days;
                return ['name' => $holiday['name'], 'date' => $holiday['date'], 'daysLeft' => $days];
            }
        }
        return null;
    }
}
