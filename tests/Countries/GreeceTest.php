<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Countries\Greece;
use Spatie\Holidays\Holidays;

afterEach(function () {
    CarbonImmutable::setTestNow();
});

it('can calculate hellenic holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'el')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot()
        ->and(Greece::make()->countryCode())->toBe('el');
});

it('moves Labour Day out of the Easter week at any time of day', function (string $now, int $year, string $date) {
    CarbonImmutable::setTestNow($now);

    $holidays = Holidays::for(country: 'el', year: $year)->get();

    expect(findDate($holidays, 'Πρωτομαγιά')?->format('Y-m-d'))->toBe($date);
})->with([
    'midnight' => '2024-01-01 00:00:00',
    'afternoon' => '2024-01-01 14:30:00',
])->with([
    [2021, '2021-05-04'],
    [2024, '2024-05-07'],
    [2025, '2025-05-01'],
    [2027, '2027-05-04'],
]);
