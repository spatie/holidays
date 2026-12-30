<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;

it('can calculate malta holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'mt')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('matches the public holidays published by the government of malta', function () {
    $holidays = Holidays::for(country: 'mt', year: 2026, locale: 'en')->get();

    $dates = array_map(fn (Holiday $holiday): string => "{$holiday->date->format('Y-m-d')} {$holiday->name}", $holidays);

    expect($dates)->toBe([
        "2026-01-01 New Year's Day",
        "2026-02-10 Feast of St. Paul's Shipwreck",
        '2026-03-19 Feast of St. Joseph',
        '2026-03-31 Freedom Day',
        '2026-04-03 Good Friday',
        "2026-05-01 Workers' Day",
        '2026-06-07 Sette Giugno',
        '2026-06-29 Feast of St. Peter and St. Paul',
        '2026-08-15 Feast of the Assumption',
        '2026-09-08 Feast of Our Lady of Victories',
        '2026-09-21 Independence Day',
        '2026-12-08 Feast of the Immaculate Conception',
        '2026-12-13 Republic Day',
        '2026-12-25 Christmas Day',
    ]);
});
