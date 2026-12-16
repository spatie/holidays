<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

afterEach(function () {
    CarbonImmutable::setTestNow();
});

it('can calculate mexican holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'mx')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('puts the Monday holidays on Mondays in any default timezone', function (string $timezone) {
    $defaultTimezone = date_default_timezone_get();
    date_default_timezone_set($timezone);

    try {
        $holidays = Holidays::for(country: 'mx', year: 2024)->get();

        expect(findDate($holidays, 'Día de la Constitución')?->format('Y-m-d'))->toBe('2024-02-05')
            ->and(findDate($holidays, 'Natalicio de Benito Juárez')?->format('Y-m-d'))->toBe('2024-03-18')
            ->and(findDate($holidays, 'Día de la Revolución')?->format('Y-m-d'))->toBe('2024-11-18');
    } finally {
        date_default_timezone_set($defaultTimezone);
    }
})->with(['UTC', 'Asia/Tokyo', 'America/Mexico_City']);

it('puts the change of federal government on 1 December until 2018 and on 1 October from 2024', function (string $now, int $year, ?string $date) {
    CarbonImmutable::setTestNow($now);

    $holidays = Holidays::for(country: 'mx', year: $year)->get();

    expect(findDate($holidays, 'Cambio de Gobierno')?->format('Y-m-d'))->toBe($date);
})->with([
    'early morning UTC' => '2024-01-01 03:00:00',
    'afternoon UTC' => '2024-01-01 15:00:00',
])->with([
    [2012, '2012-12-01'],
    [2018, '2018-12-01'],
    [2024, '2024-10-01'],
    [2025, null],
    [2030, '2030-10-01'],
]);
